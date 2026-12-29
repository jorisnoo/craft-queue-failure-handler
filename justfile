# List available recipes
default:
    @just --list

# Install dependencies
install:
    composer install

# Update dependencies
update:
    composer update

# Run the checks GitHub runs, with the installed dependencies
verify:
    composer check
