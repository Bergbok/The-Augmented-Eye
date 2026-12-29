> A school project from October 2023, made for a PHP course.

A recreation of **The Augmented Eye**, the digital news source from [VA-11 Hall-A: Cyberpunk Bartender Action](https://store.steampowered.com/app/447530/VA11_HallA_Cyberpunk_Bartender_Action). One of the project options was to create a news website, and since I was playing through VA-11 HALL-A at the time, this seemed more fun than a basic one.

It comes with articles from the game, plus user accounts, profiles, article and gallery posting, comments and an admin newsletter. See the [screenshots](screenshots).

_This website is best browsed getting comfortable. Grab some drinks, some snacks, and enjoy!_

### Running Locally

```bash
docker compose up --build # http://localhost:8080
```

```bash
vp install
vp dev
```

### Demo Accounts

| Email                                     | Password     |
| ----------------------------------------- | ------------ |
| `admin`                                   | `admin`      |
| `lana.smithee@theaugmentedeye.com`        | `awe`        |
| `kimberly.lavallette@theaugmentedeye.com` | `awe`        |
| `donovan.d.dawson@theaugemnetedeye.com`   | `Large Beer` |

Hover over the welcome message at the top left to view your profile or log out.

### Resources Used

- [Style guide](https://gist.github.com/ryansechrest/8138375)
- [VA-11 HALL-A wiki](https://va11halla.fandom.com/wiki)
- [.htaccess Editor](http://www.htaccesseditor.com/en.shtml)
- [AddToAny share buttons](https://www.addtoany.com/buttons/for/website)
- [PHPDoc reference](https://docs.phpdoc.org/3.0/guide/references/phpdoc/)
