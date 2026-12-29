import type { Metadata } from 'next'
import { notFound } from 'next/navigation'
import ArticleGrid from '@/components/ArticleGrid'
import PageShell from '@/components/PageShell'
import { authors, getArticlesByAuthor } from '@/lib/mockData'

interface AuthorPageProps {
  params: { id: string }
}

export function generateStaticParams() {
  return authors.map((author) => ({ id: author.id }))
}

export function generateMetadata({ params }: AuthorPageProps): Metadata {
  const author = authors.find((a) => a.id === params.id)
  return { title: author ? `Stories by ${author.name}` : 'Author not found' }
}

export default function AuthorPage({ params }: AuthorPageProps) {
  const author = authors.find((a) => a.id === params.id)

  if (!author) {
    notFound()
  }

  return (
    <PageShell
      title={author.name}
      intro={author.bio}
      parent={{ name: 'All Stories', href: '/articles' }}
    >
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <h2 className="mb-10 font-serif text-3xl font-bold">Stories by {author.name}</h2>
          <ArticleGrid articles={getArticlesByAuthor(author.id)} />
        </div>
      </section>
    </PageShell>
  )
}
