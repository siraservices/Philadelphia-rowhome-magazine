import type { Metadata } from 'next'
import Link from 'next/link'
import PageShell from '@/components/PageShell'
import Prose from '@/components/Prose'
import { contact, mission } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'About Us',
  description: 'Philadelphia RowHome Magazine is a family-owned quarterly, published since 2004.',
}

export default function AboutPage() {
  return (
    <PageShell title="About Us" intro="Our neighborhood’s official business and lifestyle magazine.">
      <Prose>
        <p className="lead">
          Philadelphia RowHome Magazine has been family owned and operated since 2004. Our first
          issue came out that spring, and we’ve been telling the neighborhood’s stories ever since.
        </p>
        <h2>Our mission</h2>
        <blockquote>{mission}</blockquote>
        <h2>What we publish</h2>
        <p>
          The magazine is a full-color quarterly about the food, homes, weddings, music, businesses
          and people of our neighborhoods. Our fall Salute to Service issue honors the winners of the
          Blue Sapphire Awards.
        </p>
        <p>
          You can read the <Link href="/current-issue">current issue</Link> and years of{' '}
          <Link href="/archive">back issues</Link> online.
        </p>
        <h2>Who we are</h2>
        <p>
          Dorette Rota Jackson and Dawn Rhoades publish the magazine with a team of designers,
          photographers, writers and salespeople. <Link href="/team">Meet the team</Link>.
        </p>
        <h2>Talk to us</h2>
        <p>
          Call <a href={contact.phoneHref}>{contact.phone}</a>, or see our{' '}
          <Link href="/contact">contact page</Link>.
        </p>
      </Prose>
    </PageShell>
  )
}
