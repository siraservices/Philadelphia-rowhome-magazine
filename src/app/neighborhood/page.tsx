import type { Metadata } from 'next'
import Link from 'next/link'
import ArticleGrid from '@/components/ArticleGrid'
import PageShell from '@/components/PageShell'
import { mailto } from '@/lib/magazine'
import { getLatestArticles } from '@/lib/mockData'

export const metadata: Metadata = {
  title: 'Neighborhood',
  description: 'Stories about the blocks, traditions and people of Philadelphia neighborhoods.',
}

const neighborhoodTags = ['neighborhood', 'south-philadelphia', 'fishtown', 'community', 'local', 'tradition']

export default function NeighborhoodPage() {
  const articles = getLatestArticles(Infinity).filter((article) =>
    article.tags.some((tag) => neighborhoodTags.includes(tag))
  )

  return (
    <PageShell
      title="Neighborhood"
      intro="South Philly is home. These are stories about the blocks, traditions and people around us."
    >
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <ArticleGrid articles={articles} />
        </div>
      </section>

      <section className="bg-background-light py-12 md:py-16">
        <div className="container-magazine grid grid-cols-1 gap-10 md:grid-cols-2">
          <div>
            <h2 className="mb-3 font-serif text-2xl font-bold">Find what you need nearby</h2>
            <p className="mb-6 text-lg text-text-light">
              City services, parks, markets and transit, with links and phone numbers.
            </p>
            <Link href="/directory" className="btn-primary inline-block">
              Open the local directory
            </Link>
          </div>
          <div>
            <h2 className="mb-3 font-serif text-2xl font-bold">Know a good story?</h2>
            <p className="mb-6 text-lg text-text-light">
              Tell us about the neighbor, shop or tradition we should write about next.
            </p>
            <a href={mailto('Story idea')} className="btn-secondary inline-block">
              Email a story idea
            </a>
          </div>
        </div>
      </section>
    </PageShell>
  )
}
