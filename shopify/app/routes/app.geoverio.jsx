import { useFetcher } from 'react-router'
import { authenticate } from '../shopify.server'
import { labels } from '../lookup.server.mjs'

export async function loader({ request }) {
  await authenticate.admin(request)
  return null
}

export async function action({ request }) {
  await authenticate.admin(request)
  const form = await request.formData()
  const headers = { 'Cache-Control': 'private, no-store' }
  try {
    return Response.json({ rows: await labels(form.get('q')) }, { headers })
  } catch {
    return Response.json({ error: 'Address service unavailable.' }, { status: 502, headers })
  }
}

export default function AddressSearch() {
  const fetcher = useFetcher()
  return (
    <main>
      <h1>Check a US address</h1>
      <fetcher.Form method="post">
        <label>Street or ZIP <input name="q" minLength={3} maxLength={200} required /></label>
        <button disabled={fetcher.state !== 'idle'}>Search</button>
      </fetcher.Form>
      <div aria-live="polite">
        {fetcher.data?.error && <p>{fetcher.data.error}</p>}
        {fetcher.data?.rows?.length === 0 && <p>No matches found.</p>}
        <ul>{fetcher.data?.rows?.map((label, i) => <li key={i}>{label}</li>)}</ul>
      </div>
    </main>
  )
}
