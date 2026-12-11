import { mkdir } from 'node:fs/promises';
import { chromium } from 'playwright';

const url = process.env.GALLERY_TEST_URL ?? 'http://127.0.0.1:4187';
const password = process.env.GALLERY_TEST_PASSWORD;
if (!password) throw new Error('Set GALLERY_TEST_PASSWORD for the local editor.');

const destination = 'docs/screenshots';
await mkdir(destination, { recursive: true });
const browser = await chromium.launch();
try {
    const desktop = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
    await desktop.goto(url + '/en', { waitUntil: 'networkidle' });
    await desktop.screenshot({ path: destination + '/gallery-en.png', fullPage: true });
    const mobile = await browser.newPage({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
    await mobile.goto(url + '/tr/exhibitions/quiet-forms', { waitUntil: 'networkidle' });
    await mobile.screenshot({ path: destination + '/exhibition-tr.png', fullPage: true });
    await desktop.goto(url + '/en/studio/login');
    await desktop.getByLabel('Email address').fill(process.env.GALLERY_TEST_EMAIL ?? 'editor@example.test');
    await desktop.getByLabel('Password').fill(password);
    await desktop.getByRole('button', { name: 'Sign in' }).click();
    await desktop.getByRole('heading', { name: 'Exhibition desk' }).waitFor();
    await desktop.evaluate(() => document.fonts.ready);
    await desktop.screenshot({ path: destination + '/studio-en.png', fullPage: true });
    await desktop.getByRole('link', { name: 'Quiet Forms', exact: true }).click();
    await desktop.getByRole('link', { name: 'Printable labels' }).click();
    await desktop.evaluate(() => document.fonts.ready);
    await desktop.screenshot({ path: destination + '/labels.png', fullPage: true });

    const darkContext = await browser.newContext({ colorScheme: 'dark' });
    const dark = await darkContext.newPage();
    await dark.setViewportSize({ width: 1440, height: 1000 });
    await dark.goto(url + '/en', { waitUntil: 'networkidle' });
    await dark.screenshot({ path: destination + '/gallery-en-dark.png', fullPage: true });
    const darkMobile = await darkContext.newPage();
    await darkMobile.setViewportSize({ width: 390, height: 844 });
    await darkMobile.goto(url + '/tr/exhibitions/quiet-forms', { waitUntil: 'networkidle' });
    await darkMobile.screenshot({ path: destination + '/exhibition-tr-dark.png', fullPage: true });
} finally {
    await browser.close();
}
