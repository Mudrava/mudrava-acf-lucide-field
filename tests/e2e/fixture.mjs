import { execFileSync } from 'node:child_process';
import path from 'node:path';

const SITE = process.env.WP_SITE_PATH || path.resolve(process.cwd(), 'tests/.stand/wp');
const WP_BIN = process.env.WP_BIN || 'wp';

export function resetFixtures(ids) {
	if (!ids.rocket || !ids.unknown || !ids.strict || !ids.pro) {
		throw new Error('Fixture post IDs not resolved (missing ids.json).');
	}

	const php = [
		`update_post_meta(${ids.rocket}, "icon", "rocket");`,
		`update_post_meta(${ids.unknown}, "icon", "totally-removed-icon");`,
		`update_post_meta(${ids.strict}, "icon", "rocket");`,
		`update_post_meta(${ids.strict}, "strict_icon", "totally-removed-icon");`,
		`update_post_meta(${ids.pro}, "icon", "rocket");`,
		`update_post_meta(${ids.pro}, "icon_repeater", 2);`,
		`update_post_meta(${ids.pro}, "_icon_repeater", "field_repeater");`,
		`update_post_meta(${ids.pro}, "icon_repeater_0_repeater_icon", "rocket");`,
		`update_post_meta(${ids.pro}, "_icon_repeater_0_repeater_icon", "field_repeater_icon");`,
		`update_post_meta(${ids.pro}, "icon_repeater_1_repeater_icon", "simple:github");`,
		`update_post_meta(${ids.pro}, "_icon_repeater_1_repeater_icon", "field_repeater_icon");`,
		`update_post_meta(${ids.pro}, "icon_flexible", array("icon_layout"));`,
		`update_post_meta(${ids.pro}, "_icon_flexible", "field_flexible");`,
		`update_post_meta(${ids.pro}, "icon_flexible_0_flexible_icon", "smile");`,
		`update_post_meta(${ids.pro}, "_icon_flexible_0_flexible_icon", "field_flexible_icon");`,
		'delete_transient("mudrava_lucide_unknown_values");',
		'delete_transient("mudrava_lucide_invalid_defaults");',
		'echo "reset";',
	].join(' ');

	execFileSync(WP_BIN, ['eval', php, '--path=' + SITE], { stdio: 'pipe' });
}
