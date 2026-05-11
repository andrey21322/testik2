import { test, expect } from '@playwright/test'

test.describe('Currencies Page', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/currencies')
  })

  test('shows exchange rates table', async ({ page }) => {
    await expect(page.locator('h2')).toContainText('Exchange Rates')
    await expect(page.locator('table')).toBeVisible({ timeout: 10000 })
  })

  test('has sortable columns', async ({ page }) => {
    const avgBuyHeader = page.locator('text=Avg Buy').first()
    await expect(avgBuyHeader).toBeVisible()
    await avgBuyHeader.click()
  })

  test('navigates to currency detail', async ({ page }) => {
    const usdLink = page.locator('text=Details →').first()
    await expect(usdLink).toBeVisible({ timeout: 10000 })
    await usdLink.click()
    await expect(page).toHaveURL(/\/currencies\//)
  })
})

test.describe('Currency Detail Page', () => {
  test('shows chart and bank rates', async ({ page }) => {
    await page.goto('/currencies/USD')
    await expect(page.locator('h2')).toContainText('USD / UAH')
    await expect(page.locator('text=Rate History')).toBeVisible()
  })

  test('shows date range controls', async ({ page }) => {
    await page.goto('/currencies/USD')
    await expect(page.locator('text=7 days')).toBeVisible()
    await expect(page.locator('text=30 days')).toBeVisible()
    await expect(page.locator('text=90 days')).toBeVisible()
  })
})
