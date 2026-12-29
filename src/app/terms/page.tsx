import type { Metadata } from 'next'
import Link from 'next/link'
import PageShell from '@/components/PageShell'
import Prose from '@/components/Prose'
import { contact, mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Terms of Service',
  description: 'The terms for using the Philadelphia RowHome Magazine website.',
}

// Draft for the publisher's lawyer to review.
export default function TermsPage() {
  return (
    <PageShell title="Terms of Service" intro="Last updated December 29, 2026">
      <Prose>
        <p>
          These terms cover your use of this website, which is run by {contact.company} By using the
          site, you agree to them.
        </p>
        <h2>Our content</h2>
        <p>
          Philadelphia RowHome Magazine and its contents are copyrighted. You’re welcome to read and
          link to our stories. Please don’t copy or republish them, in whole or in part, without our
          written permission.
        </p>
        <h2>What you send us</h2>
        <p>
          If you send us a letter, photo or story idea, you’re telling us that it’s yours to share and
          that we may edit and publish it. You keep the copyright.
        </p>
        <h2>General information only</h2>
        <p>
          Our stories are for general information. They aren’t medical, legal, financial or real estate
          advice. Prices, dates and rules change, so check with the source before you rely on them.
        </p>
        <h2>Images</h2>
        <p>Some images on this site were made with AI. Story and event pages label them.</p>
        <h2>Links and advertising</h2>
        <p>
          We link to sites we don’t control and aren’t responsible for what’s on them. An
          advertisement isn’t an endorsement.
        </p>
        <h2>No guarantees</h2>
        <p>
          We work to keep the site accurate and available, but we provide it as is. To the extent the
          law allows, we aren’t liable for losses that come from using it.
        </p>
        <h2>The law that applies</h2>
        <p>Pennsylvania law governs these terms.</p>
        <h2>Questions</h2>
        <p>
          <a href={mailto('Terms of service question')}>Email us</a> or see our{' '}
          <Link href="/contact">contact page</Link>. Our <Link href="/privacy">privacy policy</Link>{' '}
          explains how we handle your information.
        </p>
      </Prose>
    </PageShell>
  )
}
