import assert from 'node:assert/strict';
import { after, before, test } from 'node:test';
import { chromium } from 'playwright-core';

const baseURL = process.env.BS6_TEST_URL || `http://127.0.0.1:${process.env.PORT || 8088}`;
let browser;

before(async () => { browser = await chromium.launch(); });
after(async () => { await browser?.close(); });

async function newPage(t) {
  const page = await browser.newPage({ baseURL });
  t.after(() => page.close());
  page.setDefaultTimeout(5000);
  return page;
}

async function openSearch(t) {
  const page = await newPage(t);
  // A fresh dev wiki has no search index. Supply enough suggestions to scroll.
  const items = Array.from({ length: 14 }, (_, i) =>
    `<li><a href="/doku.php?id=result${i}">Result ${i}</a></li>`
  );
  await page.route('**/lib/exe/ajax.php', (route) => {
    const data = new URLSearchParams(route.request().postData());
    if (data.get('call') !== 'qsearch') return route.continue();
    if (data.get('q') !== 'result') return route.fulfill({ status: 503 });
    return route.fulfill({ contentType: 'text/html', body: `<ul>${items.join('')}</ul>` });
  });
  await page.goto('/doku.php?id=start');
  await page.keyboard.press('Control+k');
  const input = page.locator('#dw__cmd_input');
  const links = page.locator('#dw__cmd_results a');
  await input.fill('result');
  await links.first().waitFor();
  return { page, input, links };
}

async function destination(page, navigate) {
  const start = page.url();
  await navigate();
  await page.waitForURL((url) => url.href !== start);
  return new URL(page.url()).searchParams;
}

test('editing the query invalidates suggestions before the next response', async (t) => {
  const { page, input, links } = await openSearch(t);
  await input.press('ArrowDown');
  await input.fill('changed');
  assert.equal(await links.count(), 0);
  await input.press('ArrowDown');
  const params = await destination(page, () => input.press('Enter'));
  assert.equal(params.get('do'), 'search');
  assert.equal(params.get('q'), 'changed');
});

test('a stationary pointer does not move the keyboard selection during scrolling', async (t) => {
  const { page, input, links } = await openSearch(t);
  await links.nth(1).hover();
  for (let i = 0; i < 12; i++) await input.press('ArrowDown');
  const params = await destination(page, () => input.press('Enter'));
  assert.equal(params.get('id'), 'result11');
});

test('hovering alone keeps Enter bound to full-text search', async (t) => {
  const { page, input, links } = await openSearch(t);
  await links.nth(1).hover();
  const params = await destination(page, () => input.press('Enter'));
  assert.equal(params.get('do'), 'search');
  assert.equal(params.get('q'), 'result');
});

test('the search button submits the query even after hovering or selecting a result', async (t) => {
  const { page, input, links } = await openSearch(t);
  await input.press('ArrowDown');
  await links.nth(1).hover();
  const button = page.locator('#dw__search_dialog button[type=submit]');
  const params = await destination(page, () => button.click());
  assert.equal(params.get('do'), 'search');
  assert.equal(params.get('q'), 'result');
});

test('search filters expose their links and restore keyboard focus on Escape', async (t) => {
  const page = await newPage(t);
  await page.goto('/doku.php?id=start&do=search&q=result');
  const filter = page.locator('form.search-results-form details:has(a)').first();
  const summary = filter.locator('summary');
  await summary.focus();
  await page.keyboard.press('Space');
  const link = filter.getByRole('link').first();
  await link.waitFor();
  await page.keyboard.press('Tab');
  assert.ok(await link.evaluate((el) => el === document.activeElement));
  await page.keyboard.press('Escape');
  assert.ok(await summary.evaluate((el) => el === document.activeElement));
  assert.equal(await filter.evaluate((el) => el.open), false);
  await page.keyboard.press('Enter');
  await link.waitFor();
});
