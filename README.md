## Reproduce issue

```shell
> git clone <...>
> cd ext
> composer install
> cd ../app
> composer install
> vendor/bin/phpstan analyse
> # Modify ext/src/MyRule.php
> vendor/bin/phpstan analyse
# Result cache might not behave correctly.
# You're using custom extension in your project config
# but this extension is not part of analysed paths:
#
# - PhpstanExt\Ext\MyRule
#
# When you edit them and re-run PHPStan, the result cache will get stale.
# Add this directory to your analysed paths to get rid of this problem:
#
# - ../ext/src
```

## How was it setup

```shell
~/ext> composer init # phpstan-ext/ext
# add phpstan/phpstan as a dev dependency
~/app> composer init # phpstan-ext/app
# add phpstan/phpstan as a dev dependency
# add phpstan-ext/ext as a dev dependency
~/ext> # Setup MyRule
~/app> # Add phpstan extension configuration
```
