'use client'

import { useActionState } from 'react'
import { findAddresses } from './actions'

export default function AddressPage() {
  const [result, action, pending] = useActionState(findAddresses, {})
  return (
    <main>
      <h1>US address search</h1>
      <form action={action}>
        <label>Street or ZIP <input name="q" minLength={3} maxLength={200} required /></label>
        <button disabled={pending}>{pending ? 'Searching…' : 'Find addresses'}</button>
      </form>
      <div aria-live="polite">
        {result.error && <p>{result.error}</p>}
        {result.rows?.length === 0 && <p>No matches. Check the spelling.</p>}
        <ul>{result.rows?.map((label, i) => <li key={i}>{label}</li>)}</ul>
      </div>
    </main>
  )
}
