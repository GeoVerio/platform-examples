import assert from 'node:assert/strict'
import { labels as next } from './next/app/address/lookup.server.mjs'
import { labels as shopify } from './shopify/app/lookup.server.mjs'

process.env.GEOVERIO_API_KEY = 'fixture-only'
for (const lookup of [next, shopify]) {
  let count = 0
  globalThis.fetch = async (url, options) => {
    count++
    assert.equal(url.origin + url.pathname, 'https://autocomplete.geoverio.com/v1/autocomplete')
    assert.equal(url.searchParams.get('q'), 'A & B')
    assert.equal(url.searchParams.get('limit'), '5')
    assert.equal(options.headers.Authorization, 'Bearer fixture-only')
    assert.equal(options.redirect, 'error')
    return Response.json({ suggestions: [{ label: 'Example', internal: 1 }, {}, {label: 4}] })
  }
  assert.deepEqual(await lookup('x'), [])
  assert.equal(count, 0)
  assert.deepEqual(await lookup(' A & B '), ['Example'])
  assert.equal(count, 1)
  globalThis.fetch = async () => new Response('', { status: 429 })
  await assert.rejects(() => lookup('example'), /unavailable/)
}
console.log('Next and Shopify lookup fixtures passed')
