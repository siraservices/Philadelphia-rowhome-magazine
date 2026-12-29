import type { Metadata } from 'next'
import CategoryGrid from '@/components/CategoryGrid'
import PageShell from '@/components/PageShell'

export const metadata: Metadata = {
  title: 'Categories',
  description: 'Browse Philadelphia RowHome Magazine stories by section.',
}

export default function CategoriesPage() {
  return (
    <PageShell title="Categories" intro="Pick a section and start reading.">
      <section className="py-12 md:py-16">
        <div className="container-magazine">
          <CategoryGrid />
        </div>
      </section>
    </PageShell>
  )
}
