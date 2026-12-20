#!/usr/bin/env bash
# Coexistence test, run by the coexistence job in checks.yml against wp-env, started with the plugin as
# <slug>/ and tests/ci/pro-stub as <slug>-pro/.
#
# Price Calculator Block has NO Pro version and no free/Pro hand-off: the plugin never checks for Pro, so it must simply
# keep working with another plugin at <slug>-pro/<main file> active beside it. In both load orders:
# nothing fatal, the block is registered (from this plugin), the front page renders; then the same
# with the stub deactivated, and no PHP errors from either folder in debug.log.
# (The free+Pro version of this script, where free stays idle while Pro is active, is in
# advanced-post-block/tests/ci/coexist.sh. Switch to it if a Pro version ever ships.)
#
#   SLUG=price-calculator MAIN_FILE=plugin.php FREE_BUILD=true BLOCK=pclb/price-calculator bash tests/ci/coexist.sh
set -uo pipefail
: "${SLUG:?}" "${MAIN_FILE:?}" "${FREE_BUILD:?}" "${BLOCK:?}"
WP_ENV=${WP_ENV:-npx -y @wordpress/env@10}
FREE="$SLUG/$MAIN_FILE"
PRO="$SLUG-pro/$MAIN_FILE"
INSPECT="wp-content/plugins/$SLUG/tests/ci/coexist-inspect.php"
FAIL=0
wp() { $WP_ENV run cli wp "$@" 2>/dev/null; }
fail() { echo "::error::coexistence ($1): $2"; FAIL=1; }

[ "$FREE_BUILD" = true ] || { echo "::error::$SLUG has no Pro build; this script only tests the free plugin beside the stub"; exit 1; }

inspect() { # label -> JSON on stdout, or a failure when WordPress did not load
	local out
	out=$(wp eval-file "$INSPECT" "$SLUG" "$SLUG-pro" "$BLOCK" | grep -E '^\{' | tail -1)
	[ -n "$out" ] || { fail "$1" "WordPress did not load (fatal error?)"; echo '{}'; return; }
	echo "$out"
}

check() { # label json: the free plugin is active and registered its block
	python3 - "$1" "$2" "$SLUG" <<'PY' || FAIL=1
import json, sys
label, raw, slug = sys.argv[1:]
d = json.loads(raw) if raw.strip() else {}
if not d:
    sys.exit(1)
problems = []
if not d.get('block'):
    problems.append('the block is not registered')
elif f'/plugins/{slug}/' not in (d.get('block_from') or ''):
    problems.append(f"the block's editor script does not come from plugins/{slug}/ ({d.get('block_from') or 'none'})")
if d['loaded'].get(slug, 0) < 1:
    problems.append('the plugin loaded no files')
print(f"  {label}: PHP {d['php']}, files loaded {d['loaded']}, block from {d.get('block_from') or '?'}")
for p in problems:
    print(f'::error::coexistence ({label}): {p}')
sys.exit(1 if problems else 0)
PY
}

front() { # the front page renders
	local code
	code=$(curl -s -o /dev/null -w '%{http_code}' http://localhost:8888/)
	[ "$code" = 200 ] || fail "$1" "front page answers $code"
}

wp plugin list --fields=name,status
for order in free-first pro-first; do
	if [ "$order" = free-first ]; then list="[\"$FREE\",\"$PRO\"]"; else list="[\"$PRO\",\"$FREE\"]"; fi
	wp option update active_plugins "$list" --format=json >/dev/null
	echo "== both active, $order: $(wp option get active_plugins --format=json)"
	check "$order" "$(inspect "$order")"
	front "$order"
done

echo "== stub deactivated"
wp option update active_plugins "[\"$FREE\"]" --format=json >/dev/null
check "free alone" "$(inspect 'free alone')"
front "free alone"

$WP_ENV run cli --env-cwd=wp-content cat debug.log > coexist-debug.log 2>/dev/null || true
BAD=$(grep -iE 'PHP (Fatal|Parse|Warning|Notice|Deprecated)' coexist-debug.log | grep -E "plugins/($SLUG|$SLUG-pro)/" || true)
if [ -n "$BAD" ]; then echo "$BAD"; fail debug.log "PHP errors while both plugins were active"; fi

[ "$FAIL" = 0 ] && echo "✓ $SLUG works beside a plugin at $SLUG-pro/ in both load orders, and alone." || exit 1
