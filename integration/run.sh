#!/usr/bin/env bash
# Archive the SDK the way Composer packages it, install the archive into this
# separate project from a Composer artifact repository, and run the
# integration tests against the live API.
#
# Required environment variables:
#   MAILCHIMP_MARKETING_INTEGRATION_TEST_TOKEN  API token for the test account
#   MAILCHIMP_MARKETING_INTEGRATION_TEST_EMAIL  An address on a real domain; tests add +tags to it
set -euo pipefail

here="$(cd "$(dirname "$0")" && pwd)"
root="$(dirname "$here")"

: "${MAILCHIMP_MARKETING_INTEGRATION_TEST_TOKEN:?MAILCHIMP_MARKETING_INTEGRATION_TEST_TOKEN must be set}"
: "${MAILCHIMP_MARKETING_INTEGRATION_TEST_EMAIL:?MAILCHIMP_MARKETING_INTEGRATION_TEST_EMAIL must be set}"

cd "$here"
rm -rf artifacts vendor composer.lock .phpunit.cache

# `composer archive` applies the package's export-ignore rules from
# .gitattributes, as the distribution archive does.
mkdir artifacts
(cd "$root" && composer archive --format=zip --dir="$here/artifacts" --file=marketing-sdk)

composer install --no-interaction --no-progress
composer test
