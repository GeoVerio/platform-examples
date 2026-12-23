// Import only from a server route, action or loader.
export async function labels(input) {
  if (typeof input !== 'string') return []
  const query = input.trim()
  if (query.length < 3 || query.length > 200) return []
  const key = process.env.GEOVERIO_API_KEY?.trim()
  if (!key) throw Error('Missing GeoVerio configuration')
  const url = new URL('https://autocomplete.geoverio.com/v1/autocomplete')
  url.search = new URLSearchParams({ q: query, limit: '5' }).toString()
  const response = await fetch(url, {
    headers: { Authorization: 'Bearer ' + key },
    cache: 'no-store', signal: AbortSignal.timeout(8000), redirect: 'error'
  })
  if (!response.ok) throw Error('Address service unavailable')
  const data = await response.json()
  return data.suggestions.map(row => row.label).filter(x => typeof x === 'string').slice(0, 5)
}
