import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { test, expect } from '@playwright/test';
import { resetFixtures } from '../e2e/fixture.mjs';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const AUTH_FILE = path.join(__dirname, '../e2e/.auth/admin.json');
const IDS = JSON.parse(fs.readFileSync(path.join(__dirname, '../e2e/.auth/ids.json'), 'utf8'));
const editUrl = `/wp-admin/post.php?post=${IDS.pro}&action=edit`;

test.use({ storageState: AUTH_FILE });
test.describe.configure({ mode: 'serial' });

test.beforeEach(async () => {
	resetFixtures(IDS);
});

test('repeater rows render, add, select and persist', async ({ page }) => {
	await page.goto(editUrl);

	const repeater = page.locator('.acf-repeater').first();
	const rows = repeater.locator('.acf-row:not(.acf-clone)');

	await expect(rows).toHaveCount(2);
	await expect(rows.nth(0).locator('.mudrava-lucide-input')).toHaveValue('rocket');
	await expect(rows.nth(1).locator('.mudrava-lucide-input')).toHaveValue('simple:github');

	await repeater.locator('.acf-repeater-add-row').click();
	await expect(rows).toHaveCount(3);

	const newRow = rows.nth(2);
	const newInput = newRow.locator('.mudrava-lucide-input');

	await expect(newInput).toHaveValue('');
	await expect(newInput).toBeEnabled();

	await newRow.locator('.mudrava-lucide-selected-toggle').click();
	await newRow.locator('.mudrava-lucide-search').fill('arrow-left');
	await newRow.locator('.mudrava-lucide-icon[data-icon="arrow-left"]').click();
	await expect(newInput).toHaveValue('arrow-left');

	await page.click('#publish');
	await expect(page.locator('.notice-success')).toContainText('Post updated', { timeout: 20000 });

	await page.reload();
	await expect(rows).toHaveCount(3);
	await expect(rows.nth(2).locator('.mudrava-lucide-input')).toHaveValue('arrow-left');
});

test('flexible content value changes and persists', async ({ page }) => {
	await page.goto(editUrl);

	const flexible = page.locator('.acf-flexible-content').first();
	const row = flexible.locator('.values .layout').first();

	await expect(flexible.locator('.values .layout')).toHaveCount(1);
	await expect(row.locator('.mudrava-lucide-input')).toHaveValue('smile');

	await row.locator('.mudrava-lucide-selected-toggle').click();
	await row.locator('.mudrava-lucide-search').fill('facebook');
	await row.locator('.mudrava-lucide-icon[data-icon="simple:facebook"]').click();
	await expect(row.locator('.mudrava-lucide-input')).toHaveValue('simple:facebook');

	await page.click('#publish');
	await expect(page.locator('.notice-success')).toContainText('Post updated', { timeout: 20000 });

	await page.reload();
	await expect(row.locator('.mudrava-lucide-input')).toHaveValue('simple:facebook');
});

test('flexible content adds a layout row and persists it', async ({ page }) => {
	await page.goto(editUrl);

	const flexible = page.locator('.acf-flexible-content').first();
	const rows = flexible.locator('.values .layout');

	await expect(rows).toHaveCount(1);
	await flexible.locator('[data-name="add-layout"]').first().click();
	await page.locator('a[data-layout="icon_layout"]:visible').first().click();
	await expect(rows).toHaveCount(2);

	const newRowIndex = await rows.evaluateAll((items) => items.findIndex((item) => {
		const input = item.querySelector('.mudrava-lucide-input');

		return input && input.value === '';
	}));

	expect(newRowIndex).toBeGreaterThanOrEqual(0);

	const newRow = rows.nth(newRowIndex);
	const newInput = newRow.locator('.mudrava-lucide-input');

	await expect(newInput).toHaveValue('');
	await newRow.locator('.mudrava-lucide-selected-toggle').click();
	await newRow.locator('.mudrava-lucide-search').fill('rocket');
	await newRow.locator('.mudrava-lucide-icon[data-icon="rocket"]').first().click();
	await expect(newInput).toHaveValue('rocket');

	await page.click('#publish');
	await expect(page.locator('.notice-success')).toContainText('Post updated', { timeout: 20000 });

	await page.reload();
	await expect(rows).toHaveCount(2);

	const values = await rows.locator('.mudrava-lucide-input').evaluateAll((inputs) => inputs.map((input) => input.value));

	expect(values).toHaveLength(2);
	expect(values).toEqual(expect.arrayContaining(['smile', 'rocket']));
});
