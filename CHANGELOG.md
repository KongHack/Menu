
# Change Log
All notable changes to this project will be documented in this file.
This project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased](https://github.com/KongHack/Menu)


## [2.1.0](https://github.com/KongHack/Menu/releases/tag/2.1.0)
- Bootstrap 5 Support



## [2.0.1](https://github.com/KongHack/Menu/releases/tag/2.0.1)
- New Navbar Brand Overlay feature



## [2.0.0](https://github.com/KongHack/Menu/releases/tag/2.0.0)

### Changed

- **Breaking:** Raised the minimum supported PHP version to 8.4.
- **Breaking:** Removed the ineffective `DropDownNormal::setDefault()` method
  and `default` property. Standard dropdown panels continue to render together;
  panel switching is supported only by wide dropdowns.
- Panel loader links now reject standard dropdowns instead of emitting
  nonfunctional panel-switching JavaScript.
- Reworked the Twig sidecar around the public `GCMenu` namespace and a tracked
  package template directory.
- Moved menu, dropdown, panel, notification, and link markup out of PHP string
  builders and into namespaced Twig templates.
- Added GitHub quality/release automation, Dependabot configuration, Composer
  quality scripts, and a PHPUnit regression suite.

### Removed

- **Breaking:** Removed the unused `LoginForm` element and
  `MenuBlock::addLoginForm()`.
- Removed the obsolete generated and local-only PHPStan configuration helpers.

### Fixed

- Removed the duplicate empty `class` attribute from notification items with
  hover text.


## [1.2.8](https://github.com/KongHack/Menu/releases/tag/1.2.8)
- @GameCharmer Brand Override



## [1.2.7](https://github.com/KongHack/Menu/releases/tag/1.2.7)
- @GameCharmer Update Composer Dependencies



## [1.2.6](https://github.com/KongHack/Menu/releases/tag/1.2.6)
- @GameCharmer Add renderElements method to Menu



## [1.2.5](https://github.com/KongHack/Menu/releases/tag/1.2.5)
- @GameCharmer add missing double quote



## [1.2.4](https://github.com/KongHack/Menu/releases/tag/1.2.4)
- @GameCharmer Drop-down notice item data attributes



## [1.2.3](https://github.com/KongHack/Menu/releases/tag/1.2.3)
- @GameCharmer Drop-Down HTML element



## [1.2.2](https://github.com/KongHack/Menu/releases/tag/1.2.2)
- @GameCharmer New addHTML and getHTML methods for Menu Block



## [1.2.1](https://github.com/KongHack/Menu/releases/tag/1.2.1)
- @GameCharmer Patch LI Class



## [1.2.0](https://github.com/KongHack/Menu/releases/tag/1.2.0)
- @GameCharmer New Drop Down Notice Item object and hover text option
- @GameCharmer increase minimum PHP version to 8.0


## [1.1.12](https://github.com/KongHack/Menu/releases/tag/1.1.12)
 - @GameCharmer Adjust ID on `notification-dropdown-menu`



## [1.1.11](https://github.com/KongHack/Menu/releases/tag/1.1.11)
 - @GameCharmer Add Element IDs to menu elements



## [1.1.10](https://github.com/KongHack/Menu/releases/tag/1.1.10)
 - @GameCharmer Add ID to Drop Down Notices UL



## [1.1.9](https://github.com/KongHack/Menu/releases/tag/1.1.9)
 - @GameCharmer remove the div wrapper to fall back inline with boostrap 3



## [1.1.8](https://github.com/KongHack/Menu/releases/tag/1.1.8)
 - @GameCharmer cleanup for drop down notices, remove unused height/width



## [1.1.7](https://github.com/KongHack/Menu/releases/tag/1.1.7)
 - @GameCharmer Drop Down Notices LI and additional helper classes



## [1.1.6](https://github.com/KongHack/Menu/releases/tag/1.1.6)
 - @GameCharmer Drop Down Notices class and method



## [1.1.5](https://github.com/KongHack/Menu/releases/tag/1.1.5)
 - @GameCharmer Added an HTML override function to Drop Down Wide



## [1.1.4](https://github.com/KongHack/Menu/releases/tag/1.1.4)
 - @GameCharmer everything pre-change log
