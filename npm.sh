#!/bin/bash

docker compose exec app bash -c "
    apt update &&
    apt install -y nodejs npm &&
    npm install &&
    npm run build
"