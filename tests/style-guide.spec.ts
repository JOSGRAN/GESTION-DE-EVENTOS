import { test, expect } from '@playwright/test';

const waitTransition = async (page) => {
  await page.waitForTimeout(400);
};

test.describe('Visual regressions - Style Guide', () => {
  test('style-guide: light/default', async ({ page }) => {
    await page.goto('/style-guide');
    await page.evaluate(() => {
      document.documentElement.setAttribute('data-theme', 'light');
      document.documentElement.setAttribute('data-brand', 'default');
    });
    await waitTransition(page);
    await expect(page).toHaveScreenshot('style-guide-light-default.png', {
      maxDiffPixels: 100,
      maxDiffPixelRatio: 0.01,
      threshold: 0.2,
    });
  });

  test('style-guide: dark/default', async ({ page }) => {
    await page.goto('/style-guide');
    await page.evaluate(() => {
      document.documentElement.setAttribute('data-theme', 'dark');
      document.documentElement.setAttribute('data-brand', 'default');
    });
    await waitTransition(page);
    await expect(page).toHaveScreenshot('style-guide-dark-default.png', {
      maxDiffPixels: 100,
      maxDiffPixelRatio: 0.01,
      threshold: 0.2,
    });
  });

  test('style-guide: light/tuMarca', async ({ page }) => {
    await page.goto('/style-guide');
    await page.evaluate(() => {
      document.documentElement.setAttribute('data-theme', 'light');
      document.documentElement.setAttribute('data-brand', 'tuMarca');
    });
    await waitTransition(page);
    await expect(page).toHaveScreenshot('style-guide-light-tuMarca.png', {
      maxDiffPixels: 120,
      maxDiffPixelRatio: 0.012,
      threshold: 0.2,
    });
  });

  test('style-guide: dark/tuMarca', async ({ page }) => {
    await page.goto('/style-guide');
    await page.evaluate(() => {
      document.documentElement.setAttribute('data-theme', 'dark');
      document.documentElement.setAttribute('data-brand', 'tuMarca');
    });
    await waitTransition(page);
    await expect(page).toHaveScreenshot('style-guide-dark-tuMarca.png', {
      maxDiffPixels: 120,
      maxDiffPixelRatio: 0.012,
      threshold: 0.2,
    });
  });
});

test.describe('Visual regressions - Login toggles', () => {
  test('login: toggles visible and brand applied', async ({ page }) => {
    await page.goto('/login');
    // Asegurar controles presentes (cuando existan)
    const themeSelect = page.locator('[data-theme-toggle]').first();
    const brandSelect = page.locator('[data-brand-toggle]').first();
    await expect(themeSelect).toBeVisible();
    await expect(brandSelect).toBeVisible();

    await page.evaluate(() => {
      document.documentElement.setAttribute('data-theme', 'light');
      document.documentElement.setAttribute('data-brand', 'tuMarca');
    });
    await waitTransition(page);

    await expect(page).toHaveScreenshot('login-light-tuMarca.png', {
      maxDiffPixels: 120,
      maxDiffPixelRatio: 0.012,
      threshold: 0.2,
    });
  });
});