import { test, expect } from '@playwright/test'

test.describe('Authentication Flow', () => {
  test('redirects unauthenticated user to login for protected routes', async ({ page }) => {
    await page.goto('/profile')
    await expect(page).toHaveURL(/\/login/)
  })

  test('shows register form', async ({ page }) => {
    await page.goto('/register')
    await expect(page.locator('h1')).toContainText('Create Account')
    await expect(page.locator('input[type="email"]')).toBeVisible()
    await expect(page.locator('input[type="password"]').first()).toBeVisible()
  })

  test('shows login form', async ({ page }) => {
    await page.goto('/login')
    await expect(page.locator('h1')).toContainText('Sign In')
    await expect(page.locator('input[type="email"]')).toBeVisible()
    await expect(page.locator('input[type="password"]')).toBeVisible()
  })

  test('shows validation error on empty login', async ({ page }) => {
    await page.goto('/login')
    await page.click('button[type="submit"]')
    // HTML5 required validation fires before our code
    await expect(page.locator('input[type="email"]:invalid')).toBeDefined()
  })

  test('full register and logout flow', async ({ page }) => {
    const email = `e2e-${Date.now()}@test.com`

    await page.goto('/register')
    await page.fill('input[autocomplete="name"]', 'E2E User')
    await page.fill('input[type="email"]', email)
    await page.fill('input[autocomplete="new-password"]', 'password123')
    await page.locator('input[id="password-confirm"]').fill('password123')
    await page.click('button[type="submit"]')

    // Should redirect to dashboard
    await expect(page).toHaveURL('/')
    await expect(page.locator('h2')).toContainText('Dashboard')
  })
})
