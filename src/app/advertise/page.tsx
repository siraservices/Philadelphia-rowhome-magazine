import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import Prose from '@/components/Prose'
import { contact, mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Advertise',
  description: 'Advertise with Philadelphia RowHome Magazine. Request our media kit and rates.',
}

export default function AdvertisePage() {
  return (
    <PageShell title="Advertise" intro="Put your business in front of the neighborhood.">
      <Prose>
        <p className="lead">
          Philadelphia RowHome Magazine has promoted local businesses since 2004. We publish four
          full-color issues a year, in print and online.
        </p>
        <h2>How to get started</h2>
        <ol>
          <li>
            <a href={mailto('Media kit request')}>Email us for the media kit</a>. It has our
            advertising rates.
          </li>
          <li>Tell us about your business and who you want to reach.</li>
          <li>We’ll talk through which issue fits best.</li>
        </ol>
        <p>
          Prefer to talk? Call <a href={contact.phoneHref}>{contact.phone}</a>.
        </p>
        <h2>Thinking longer term?</h2>
        <p>Ask about signing up for four issues, and about joining the PRH Business Network.</p>
      </Prose>
    </PageShell>
  )
}
