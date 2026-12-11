import { randomUUID } from 'node:crypto';
import { fileURLToPath } from 'node:url';
import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';

const artworkFixture = fileURLToPath(new URL('../../public/images/still-ring.webp', import.meta.url));
const accessibilityTags = ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'];

async function signIn(page) {
    const password = process.env.GALLERY_TEST_PASSWORD;
    if (!password) {
        throw new Error('Set GALLERY_TEST_PASSWORD to the password for the disposable browser-test editor.');
    }

    await page.goto('/en/studio/login');
    await page.getByLabel('Email address').fill(process.env.GALLERY_TEST_EMAIL ?? 'editor@example.test');
    await page.getByLabel('Password').fill(password);
    await page.getByRole('button', { name: 'Sign in' }).click();
    await expect(page.getByRole('heading', { name: 'Exhibition desk' })).toBeVisible();
}

async function checkAccessibility(page) {
    const results = await new AxeBuilder({ page }).withTags(accessibilityTags).analyze();
    expect(results.violations).toEqual([]);
}

test('the public gallery supports language switching, keyboard navigation, and mobile layouts', async ({ page }) => {
    await page.goto('/en');
    await expect(page.getByRole('heading', { name: 'Quiet Forms' })).toBeVisible();
    await expect(page.getByText('Field Notes')).toHaveCount(0);
    await page.keyboard.press('Tab');
    await expect(page.getByRole('link', { name: 'Skip to main content' })).toBeFocused();
    await checkAccessibility(page);

    await page.getByRole('link', { name: 'View exhibition' }).click();
    await expect(page.getByRole('heading', { name: 'Artworks' })).toBeVisible();
    await page.setViewportSize({ width: 390, height: 844 });
    await page.getByRole('link', { name: 'Türkçe' }).click();
    await expect(page.locator('html')).toHaveAttribute('lang', 'tr');
    await expect(page.getByRole('heading', { name: 'Sessiz Biçimler' })).toBeVisible();
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(390);
    await checkAccessibility(page);
});

test('the studio supports drafting, local image upload, publication, and bilingual print labels', async ({ page, request }) => {
    const slug = 'paper-light-' + randomUUID();
    await signIn(page);
    await checkAccessibility(page);
    await page.getByRole('link', { name: 'New exhibition' }).click();
    await page.getByLabel('URL slug').fill(slug);
    await page.getByLabel('Starts').fill('2024-02-01');
    await page.getByLabel('Ends').fill('2024-03-01');
    await page.getByLabel('English title').fill('Paper Light');
    await page.getByLabel('English description').fill('Works in folded paper.');
    await page.getByLabel('English venue name').fill('South Room');
    await page.getByLabel('Turkish title').fill('Kâğıt Işığı');
    await page.getByLabel('Turkish description').fill('Katlanmış kâğıt eserler.');
    await page.getByLabel('Turkish venue name').fill('Güney Salonu');
    await page.getByLabel('Ends').fill('2024-01-01');
    await page.getByRole('button', { name: 'Create draft' }).click();
    await expect(page.getByLabel('Ends')).toHaveAttribute('aria-invalid', 'true');
    await page.getByLabel('Ends').fill('2024-03-01');
    await page.getByRole('button', { name: 'Create draft' }).click();
    await expect(page.getByRole('status')).toContainText('Draft created.');
    const publicUrl = '/en/exhibitions/' + slug;
    expect((await request.get(publicUrl)).status()).toBe(404);

    await page.getByRole('link', { name: 'Add artwork' }).click();
    await page.getByLabel('Artist', { exact: true }).fill('Leyla Kaan');
    await page.getByLabel('English title').fill('Folded Proof');
    await page.getByLabel('Turkish title').fill('Katlanmış Kanıt');
    await page.getByLabel('English medium').fill('Paper');
    await page.getByLabel('Turkish medium').fill('Kâğıt');
    await page.getByLabel('Image', { exact: true }).setInputFiles(artworkFixture);
    await page.getByRole('button', { name: 'Save artwork' }).click();
    await expect(page.getByRole('status')).toContainText('Artwork saved.');

    await page.getByRole('button', { name: 'Publish exhibition' }).click();
    await expect(page.getByRole('status')).toContainText('Exhibition published.');
    expect((await request.get(publicUrl)).status()).toBe(200);

    await page.getByRole('link', { name: 'Printable labels' }).click();
    await expect(page.getByRole('heading', { name: 'Folded Proof' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Katlanmış Kanıt' })).toBeVisible();
    await page.emulateMedia({ media: 'print' });
    await expect(page.getByRole('button', { name: 'Print labels' })).toBeHidden();
    await expect(page.getByRole('heading', { name: 'Katlanmış Kanıt' })).toBeVisible();
    await page.emulateMedia({ media: 'screen' });
    await page.getByRole('link', { name: 'Back to exhibition' }).click();
    await page.getByRole('button', { name: 'Unpublish' }).click();
    await expect(page.getByRole('status')).toContainText('Exhibition moved to drafts.');
    expect((await request.get(publicUrl)).status()).toBe(404);
});

test('the theme follows the system color scheme and the toggle is remembered in both languages', async ({ browser, baseURL }) => {
    const context = await browser.newContext({ colorScheme: 'dark', baseURL });
    const page = await context.newPage();
    try {
        await page.goto('/tr');
        const root = page.locator('html');
        await expect(root).toHaveAttribute('data-theme', 'dark');
        await checkAccessibility(page);
        await page.getByRole('button', { name: 'Açık temaya geç' }).click();
        await expect(root).toHaveAttribute('data-theme', 'light');
        await page.getByRole('link', { name: 'English' }).click();
        await expect(root).toHaveAttribute('data-theme', 'light');
        await page.getByRole('button', { name: 'Switch to dark theme' }).click();
        await expect(root).toHaveAttribute('data-theme', 'dark');
        await page.getByRole('link', { name: 'View exhibition' }).click();
        await expect(page.getByRole('heading', { name: 'Artworks' })).toBeVisible();
        await expect(root).toHaveAttribute('data-theme', 'dark');
        await checkAccessibility(page);
    } finally {
        await context.close();
    }
});
