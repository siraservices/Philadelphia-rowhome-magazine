import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import Prose from '@/components/Prose'
import { contact, mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Submit News',
  description: 'Send Philadelphia RowHome Magazine a story idea, event, letter or photo.',
}

export default function SubmitPage() {
  return (
    <PageShell title="Submit News" intro="The best stories come from the neighborhood. Send us yours.">
      <Prose>
        <h2>Story ideas</h2>
        <p>
          Tell us who or what the story is about, where it’s happening, and how we can reach you.{' '}
          <a href={mailto('Story idea')}>Email a story idea</a>.
        </p>
        <h2>Events</h2>
        <p>
          Include the name, date, time, address, cost and a link.{' '}
          <a href={mailto('Event for the RowHome calendar')}>Email an event</a>.
        </p>
        <h2>Letters</h2>
        <p>
          Enjoyed a story, or see it differently? Add your name and neighborhood.{' '}
          <a href={mailto('Letter to the publishers')}>Email a letter</a>.
        </p>
        <h2>Photos</h2>
        <p>
          Only send photos you took or have permission to share. Tell us who is in them and who took
          them. <a href={mailto('Photo submission')}>Email a photo</a>.
        </p>
        <h2>By mail</h2>
        <p>
          {contact.company}, {contact.poBox}, {contact.city}
        </p>
        <p>We can’t promise to publish everything we receive.</p>
      </Prose>
    </PageShell>
  )
}
