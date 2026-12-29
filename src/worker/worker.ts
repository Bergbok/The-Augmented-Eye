// Cloudflare Worker that starts the site's container on demand and forwards requests to it
// https://developers.cloudflare.com/containers/api/durable-object-container/

import { DurableObject } from 'cloudflare:workers';

const PORT = 80;
const SLEEP_AFTER_MS = 2 * 60 * 1000;
// only matters if going to sleep through the alarm fails
const INACTIVITY_TIMEOUT_MS = 5 * SLEEP_AFTER_MS;

export class TheAugmentedEye extends DurableObject {
    #starting: Promise<void> | undefined;
    #stopping: Promise<void> | undefined;

    constructor(ctx: DurableObjectState, env: Env) {
        super(ctx, env);
        const container = ctx.container;
        if (container?.running) {
            void ctx.blockConcurrencyWhile(() =>
                container.setInactivityTimeout(INACTIVITY_TIMEOUT_MS),
            );
        }
    }

    async fetch(request: Request): Promise<Response> {
        const container = this.#container;

        // every request pushes back the moment the container goes to sleep
        await this.ctx.storage.setAlarm(Date.now() + SLEEP_AFTER_MS);

        await this.#stopping;
        // concurrent requests share the same startup
        this.#starting ??= this.#start(container).finally(() => {
            this.#starting = undefined;
        });
        await this.#starting;

        const url = new URL(request.url);
        const forwarded = new Request(url.href.replace(/^https:/, 'http:'), request);
        forwarded.headers.set('X-Forwarded-Proto', url.protocol.slice(0, -1));

        return container.getTcpPort(PORT).fetch(forwarded);
    }

    /** stops the container, which wipes everything visitors posted */
    async alarm(): Promise<void> {
        const container = this.#container;
        if (!container.running) {
            return;
        }
        this.#stopping = container.destroy().finally(() => {
            this.#stopping = undefined;
        });
        await this.#stopping;
    }

    get #container(): Container {
        if (!this.ctx.container) {
            throw new Error('No container is configured for TheAugmentedEye');
        }
        return this.ctx.container;
    }

    async #start(container: Container): Promise<void> {
        if (!container.running) {
            container.start({
                image: container.images.base,
                instance: 'basic',
                enableInternet: false,
            });
            this.ctx.waitUntil(
                container
                    .monitor()
                    .catch((error: unknown) => console.error('Container failed:', error)),
            );
        }
        await container.setInactivityTimeout(INACTIVITY_TIMEOUT_MS);

        const port = container.getTcpPort(PORT);
        for (let attempt = 0; attempt < 150 && container.running; attempt++) {
            try {
                const response = await port.fetch('http://container/images/logo.png', {
                    method: 'HEAD',
                    signal: AbortSignal.timeout(1000),
                });
                if (response.ok) {
                    return;
                }
            } catch {
                // not listening yet
            }
            await scheduler.wait(200);
        }
        throw new Error('The container did not become ready in time');
    }
}

export default {
    fetch(request: Request, _env: Env, ctx: ExecutionContext): Promise<Response> {
        // always the same instance, so sessions and data stay consistent between requests
        return ctx.exports.TheAugmentedEye.getByName('site').fetch(request);
    },
} satisfies ExportedHandler<Env>;
