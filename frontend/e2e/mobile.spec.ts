import { test, expect } from '@playwright/test'

test.describe('Mobile Responsiveness', () => {
  test.use({ viewport: { width: 375, height: 812 } })

  test('sidebar is hidden on mobile by default', async ({ page }) => {
    await page.goto('/')
    const sidebar = page.locator('aside').first()
    // On mobile, sidebar is translated off-screen (-translate-x-full)
    await expect(sidebar).toHaveClass(/-translate-x-full/)
  })

  test('hamburger button opens sidebar on mobile', async ({ page }) => {
    await page.goto('/')
    const hamburger = page.locator('button[aria-label="Open sidebar"]')
    await expect(hamburger).toBeVisible()
    await hamburger.click()

    const sidebar = page.locator('aside').first()
    await expect(sidebar).toHaveClass(/translate-x-0/)
  })

  test('404 page renders on mobile', async ({ page }) => {
    await page.goto('/this-does-not-exist')
    await expect(page.locator('text=404')).toBeVisible()
  })
})
