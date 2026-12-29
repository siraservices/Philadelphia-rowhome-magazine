import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import { contact, mailto } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Contact Us',
  description: 'Call, email or write to Philadelphia RowHome Magazine.',
}

const reasons = [
  { title: 'Story ideas and letters', text: 'Tell us what we should be writing about.', subject: 'Story idea' },
  { title: 'Advertising', text: 'Ask for our media kit and rates.', subject: 'Media kit request' },
  { title: 'Subscriptions', text: 'Start, change or ask about a subscription.', subject: 'Subscription question' },
  { title: 'Corrections', text: 'Tell us what we got wrong and where you saw it.', subject: 'Correction' },
]

export default function ContactPage() {
  return (
    <PageShell title="Contact Us" intro="We’d love to hear from you.">
      <section className="py-12 md:py-16">
        <div className="container-magazine grid grid-cols-1 gap-12 lg:grid-cols-3">
          <address className="space-y-6 not-italic">
            <div>
              <h2 className="mb-1 font-serif text-xl font-bold">Phone</h2>
              <a href={contact.phoneHref} className="text-lg text-red-700 underline">
                {contact.phone}
              </a>
            </div>
            <div>
              <h2 className="mb-1 font-serif text-xl font-bold">Email</h2>
              <a href={`mailto:${contact.email}`} className="break-all text-lg text-red-700 underline">
                {contact.email}
              </a>
            </div>
            <div>
              <h2 className="mb-1 font-serif text-xl font-bold">Mail</h2>
              <p className="text-lg">
                {contact.company}
                <br />
                {contact.poBox}
                <br />
                {contact.city}
              </p>
            </div>
          </address>

          <ul className="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:col-span-2">
            {reasons.map((reason) => (
              <li key={reason.title} className="border-t-2 border-primary-black pt-4">
                <h2 className="font-serif text-xl font-bold">{reason.title}</h2>
                <p className="mb-3 mt-1 text-text-light">{reason.text}</p>
                <a href={mailto(reason.subject)} className="font-medium text-red-700 underline">
                  Email us about this
                </a>
              </li>
            ))}
          </ul>
        </div>
      </section>
    </PageShell>
  )
}
