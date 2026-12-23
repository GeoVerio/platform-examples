'use server'

import { auth } from '@/auth'
import { labels } from './lookup.server.mjs'

export async function findAddresses(previous, form) {
  const session = await auth()
  if (!session?.user) return { error: 'Please sign in.' }
  try {
    return { rows: await labels(form.get('q')) }
  } catch {
    return { error: 'Lookup unavailable. Try again later.' }
  }
}
