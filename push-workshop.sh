#!/usr/bin/env bash

set -euo pipefail

repository_root="$(git rev-parse --show-toplevel)"
git_directory="$(git rev-parse --path-format=absolute --git-dir)"
credential_file="$git_directory/avin-github-credentials"
branch="$(git branch --show-current)"
remote="origin"
credential_helper="store --file=$credential_file"

if [ -z "$branch" ]; then
    echo "Cannot push because no branch is checked out."
    exit 1
fi

if [ ! -f "$credential_file" ]; then
    echo "First-time setup for this repository only."
    read -r -p "GitHub username [Avin7884]: " username
    username="${username:-Avin7884}"
    read -r -s -p "GitHub personal access token: " token
    printf '\n'

    printf 'protocol=https\nhost=github.com\nusername=%s\npassword=%s\n\n' "$username" "$token" \
        | git -c credential.helper= -c credential.helper="$credential_helper" credential approve
    unset token
fi

git -c credential.helper= -c credential.helper="$credential_helper" push -u "$remote" "$branch"
