# Slendium Framework

![No AI](https://custom-icon-badges.demolab.com/badge/No%20AI-2f2f2f?logo=non-ai&logoColor=white&logoSize=auto)
![PHP Version](https://img.shields.io/badge/PHP-%E2%89%A58.6-4f5b93)
![Packagist Version](https://img.shields.io/packagist/v/slendium/framework)
![Packagist License](https://img.shields.io/packagist/l/slendium/framework)
![Packagist Downloads](https://img.shields.io/packagist/dt/slendium/framework)

A framework for creating HTTP- or CLI-based applications in PHP.

* Fully covered in tests and PHPStan annotations
* Routing for HTTP requests and CLI commands
* Gated architecture: modules never run before the framework verifies the request
* Based on dependency injection

That this package provides a minimum of features needed for (static) applications.
Most real applications will require integration with a database and user authentication.
The [slendium/framework-ocd](https://git.frisiapp.com/slendium/framework-ocd) package provides a default
implementation based on the [slendium/ocd](https://git.frisiapp.com/slendium/ocd) ORM.

## Installation

Run `composer require slendium/framework` to add it to your project.

## Roadmap

Still subject to change, but currently this is roughly the plan (must-haves):

1. **[Done]** Request → Dependency-injected Resource → Response
1. CLI commands with autocomplete
1. Inter-module communication
1. Localization / static translations
