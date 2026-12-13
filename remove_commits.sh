#!/usr/bin/env bash
# Remove the last N commits, keeping their file changes staged locally.
set -euo pipefail

usage() {
    printf 'Usage: %s [N]\nRemoves N commits (default: 1) and force-pushes to origin.\n' "${0##*/}"
}

if [[ $# -eq 1 && ( $1 == --help || $1 == -h ) ]]; then
    usage
    exit 0
fi

count=${1:-1}
if [[ $# -gt 1 || ! $count =~ ^[1-9][0-9]*$ ]]; then
    usage >&2
    printf 'Error: N must be a positive integer.\n' >&2
    exit 1
fi

cd -- "$(dirname -- "${BASH_SOURCE[0]}")"
branch=$(git symbolic-ref --quiet --short HEAD) || {
    printf 'Error: Check out a branch before running this script.\n' >&2
    exit 1
}
target=$(git rev-parse --verify "HEAD~${count}^{commit}" 2>/dev/null) || {
    printf 'Error: Cannot remove %s commits; at least one commit must remain.\n' "$count" >&2
    exit 1
}
git remote get-url origin >/dev/null

printf 'Commits to remove from %s:\n' "$branch"
git --no-pager log --oneline "$target..HEAD"
printf '\nThis rewrites origin/%s. File changes will stay staged locally.\n' "$branch"
read -r -p 'Type REMOVE to continue: ' confirmation
if [[ $confirmation != REMOVE ]]; then
    printf 'Cancelled.\n'
    exit 0
fi

git reset --soft "$target"
if ! git push --force-with-lease origin "HEAD:refs/heads/$branch"; then
    printf 'Push failed. The local reset succeeded; your file changes are still staged.\n' >&2
    exit 1
fi
printf 'Removed %s commits from %s and origin/%s. File changes are still staged locally.\n' "$count" "$branch" "$branch"
