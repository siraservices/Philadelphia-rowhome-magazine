import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import Prose from '@/components/Prose'
import { contact, mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Accessibility',
  description: 'Our accessibility goals and how to get help using this site.',
}

export default function AccessibilityPage() {
  return (
    <PageShell title="Accessibility" intro="We want everyone in the neighborhood to be able to read RowHome.">
      <Prose>
        <h2>Our goal</h2>
        <p>
          We’re working toward the Web Content Accessibility Guidelines (WCAG) 2.1, level AA. The
          site hasn’t been independently tested, and some parts may still fall short.
        </p>
        <h2>Known limits</h2>
        <p>
          The online reader for our printed issues is run by Issuu and may be hard to use with a
          screen reader or keyboard.
        </p>
        <h2>Need help?</h2>
        <p>
          If something on the site doesn’t work for you, tell us which page and what went wrong.{' '}
          <a href={mailto('Accessibility help')}>Email us</a> or call{' '}
          <a href={contact.phoneHref}>{contact.phone}</a>, and we’ll do our best to help.
        </p>
      </Prose>
    </PageShell>
  )
}
