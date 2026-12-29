import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import Prose from '@/components/Prose'
import { contact, mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Privacy Policy',
  description: 'How Philadelphia RowHome Magazine handles your information.',
}

// Draft for the publisher's lawyer to review. Update it whenever the site starts using
// analytics, a newsletter service or payments.
export default function PrivacyPage() {
  return (
    <PageShell title="Privacy Policy" intro="Last updated December 29, 2026">
      <Prose>
        <p>
          This policy explains what information this website handles. The site is run by{' '}
          {contact.company}, publisher of Philadelphia RowHome Magazine.
        </p>
        <h2>What we collect</h2>
        <ul>
          <li>
            <strong>What you send us.</strong> If you email, call or write, we may keep your message
            and contact details so we can reply.
          </li>
          <li>
            <strong>Newsletter and subscriptions.</strong> If you give us your details to subscribe,
            we use them to deliver what you signed up for.
          </li>
          <li>
            <strong>Technical records.</strong> Like most websites, our hosting provider may log
            basic details such as your IP address, browser and the pages you request. This keeps the
            site running and secure.
          </li>
        </ul>
        <p>We don’t use advertising trackers or analytics tools on this site.</p>
        <h2>Other companies involved</h2>
        <ul>
          <li>
            <strong>Issuu</strong> supplies the reader on our magazine pages. When it loads, Issuu
            receives your IP address and may set its own cookies.
          </li>
          <li>
            <strong>Google Fonts</strong> supplies some of our typefaces, so Google receives your IP
            address when they load.
          </li>
          <li>
            <strong>Links to other sites.</strong> Social networks, event pages and other sites we
            link to have their own policies.
          </li>
        </ul>
        <h2>Sharing</h2>
        <p>
          We don’t sell your personal information. We share it only with companies that help us run
          the site and deliver the magazine, or when the law requires it.
        </p>
        <h2>Your choices</h2>
        <p>
          You can ask what we have about you, or ask us to correct or delete it.{' '}
          <a href={mailto('Privacy request')}>Email us</a> or call{' '}
          <a href={contact.phoneHref}>{contact.phone}</a>.
        </p>
        <h2>Children</h2>
        <p>This site isn’t aimed at children under 13, and we don’t knowingly collect their information.</p>
        <h2>Changes</h2>
        <p>If this policy changes, we’ll post the new version here with a new date.</p>
      </Prose>
    </PageShell>
  )
}
