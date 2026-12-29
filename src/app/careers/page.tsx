import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import Prose from '@/components/Prose'
import { contact, mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Careers',
  description: 'Work with or contribute to Philadelphia RowHome Magazine.',
}

export default function CareersPage() {
  return (
    <PageShell title="Careers" intro="Work with the people who tell the neighborhood’s stories.">
      <Prose>
        <h2>Open positions</h2>
        <p>There are no open positions posted here right now.</p>
        <h2>Introduce yourself</h2>
        <p>
          If you write, take photos, design or sell advertising and you know the neighborhood, send
          us a short note about yourself and a few samples of your work.
        </p>
        <p>
          <a href={mailto('Working with RowHome')}>Email us</a> or call{' '}
          <a href={contact.phoneHref}>{contact.phone}</a>.
        </p>
      </Prose>
    </PageShell>
  )
}
