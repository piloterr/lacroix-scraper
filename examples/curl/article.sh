#!/usr/bin/env bash
# La Croix Article API – cURL example
# Usage: PILOTERR_API_KEY=your-key ./article.sh
set -euo pipefail

curl -sS --fail-with-body -G "https://api.piloterr.com/v2/lacroix/article" \
  -H "x-api-key: ${PILOTERR_API_KEY}" \
  --data-urlencode query=https://www.la-croix.com/Monde/Ameriques/Le-Bresil-pays-secoue-affaires-corruption
