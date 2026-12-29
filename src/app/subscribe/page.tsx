import type { Metadata } from 'next'
import PageShell from '@/components/PageShell'
import { contact, mailto, subscription } from '@/lib/magazine'

export const metadata: Metadata = {
  title: 'Subscribe',
  description: `One year of Philadelphia RowHome Magazine, four print issues, for $${subscription.price}.`,
}

const linkClasses = 'text-red-700 underline underline-offset-2 hover:text-red-900'

export default function SubscribePage() {
  const onlineTotal = subscription.price + subscription.onlineFee

  return (
    <PageShell title="Subscribe" intro="Four print issues a year, shipped anywhere in the U.S.">
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <div className="mx-auto max-w-4xl">
            <div className="text-center">
              <h2 className="font-serif text-3xl font-bold">One-year subscription</h2>
              <p className="mt-4 text-5xl font-bold">${subscription.price}</p>
              <p className="mt-3 text-text-light">
                Four issues, starting with the next one we publish.
              </p>
            </div>

            <div className="mt-12 grid gap-8 md:grid-cols-2">
              <div className="flex flex-col border-t-2 border-primary-black pt-6">
                <h3 className="font-serif text-2xl font-bold">Buy online</h3>
                <p className="mb-6 mt-3 text-text-light">
                  ${onlineTotal} in total: ${subscription.price} plus a ${subscription.onlineFee}{' '}
                  service fee. Pay by card or PayPal in our online store.
                </p>
                <a
                  href={subscription.storeUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="btn-primary mt-auto self-start"
                >
                  Buy online for ${onlineTotal}
                </a>
              </div>

              <div className="border-t-2 border-primary-black pt-6">
                <h3 className="font-serif text-2xl font-bold">Pay by mail</h3>
                <p className="mt-3 text-text-light">
                  Skip the fee with a check or money order for ${subscription.price}. First,{' '}
                  <a href={mailto('Subscription by mail')} className={linkClasses}>
                    email us your address
                  </a>
                  . Then mail your payment to:
                </p>
                <address className="mt-4 not-italic">
                  Philadelphia RowHome Magazine
                  <br />
                  {contact.poBox}
                  <br />
                  {contact.city}
                </address>
              </div>
            </div>

            <p className="mt-12 text-center">
              Questions? Call{' '}
              <a href={contact.phoneHref} className={linkClasses}>
                {contact.phone}
              </a>
              .
            </p>
          </div>
        </div>
      </section>

      <section className="bg-background-light py-12 md:py-16">
        <div className="container-magazine">
          <h2 className="mb-8 font-serif text-3xl font-bold">What you’ll get</h2>
          <ul className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            {subscription.issues.map((issue) => (
              <li key={issue.season} className="border-t-2 border-primary-black pt-4">
                <h3 className="font-serif text-xl font-bold">{issue.season}</h3>
                <p className="mt-1">{issue.theme}</p>
                <p className="mt-1 text-sm text-text-light">{issue.month}</p>
              </li>
            ))}
          </ul>
          <p className="mt-10">
            Just want the emails?{' '}
            <a
              href={subscription.newsletterUrl}
              target="_blank"
              rel="noopener noreferrer"
              className={linkClasses}
            >
              Sign up for our free newsletter
            </a>
            .
          </p>
        </div>
      </section>
    </PageShell>
  )
}
