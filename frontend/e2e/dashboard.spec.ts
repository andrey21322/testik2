import { test, expect } from '@playwright/test'

test.describe('Dashboard', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('renders page title', async ({ page }) => {
    await expect(page.locator('h2')).toContainText('Dashboard')
  })

  test('shows currency cards for all 5 currencies', async ({ page }) => {
    const currencies = ['USD', 'EUR', 'GBP', 'CHF', 'PLN']

    for (const currency of currencies) {
      await expect(page.locator(`text=${currency}`).first()).toBeVisible({ timeout: 10000 })
    }
  })

  test('shows navigation sidebar', async ({ page }) => {
    await expect(page.locator('text=Banks').first()).toBeVisible()
    await expect(page.locator('text=Rates').first()).toBeVisible()
    await expect(page.locator('text=Branch Map').first()).toBeVisible()
  })

  test('navigates to banks page', async ({ page }) => {
    if ((page.viewportSize()?.width ?? 1280) < 1024) {
      await page.locator('button[aria-label="Open sidebar"]').click()
      // Wait for 300ms CSS slide-in transition to complete
      await page.waitForFunction(() => {
        const aside = document.querySelector('aside')
        if (!aside) return false
        const t = window.getComputedStyle(aside).transform
        if (t === 'none') return true
        return new DOMMatrix(t).m41 > -1
      })
    }
    await page.locator('aside a[href="/banks"]').click()
    await expect(page).toHaveURL('/banks')
  })

  test('navigates to currencies page', async ({ page }) => {
    if ((page.viewportSize()?.width ?? 1280) < 1024) {
      await page.locator('button[aria-label="Open sidebar"]').click()
      // Wait for 300ms CSS slide-in transition to complete
      await page.waitForFunction(() => {
        const aside = document.querySelector('aside')
        if (!aside) return false
        const t = window.getComputedStyle(aside).transform
        if (t === 'none') return true
        return new DOMMatrix(t).m41 > -1
      })
    }
    await page.locator('aside a[href="/currencies"]').click()
    await expect(page).toHaveURL('/currencies')
  })
})
