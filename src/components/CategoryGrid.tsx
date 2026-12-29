import Image from 'next/image'
import Link from 'next/link'
import { categories, getArticlesByCategory } from '@/lib/mockData'

export default function CategoryGrid() {
  return (
    <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
      {categories.map((category) => {
        const articles = getArticlesByCategory(category.slug)
        const cover = articles[0]

        return (
          <Link
            key={category.id}
            href={`/category/${category.slug}`}
            className="group relative h-56 overflow-hidden bg-primary-black"
          >
            {cover && (
              <Image
                src={cover.featuredImage}
                alt=""
                fill
                sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw"
                style={{ objectPosition: cover.imagePosition }}
                className="object-cover transition-transform duration-300 group-hover:scale-105"
              />
            )}
            <span className="absolute inset-0 bg-black/50 transition-colors group-hover:bg-black/40" />
            <span className="absolute bottom-0 left-0 p-6 text-white">
              <span className="block font-serif text-2xl font-bold">{category.name}</span>
              <span className="mt-1 block text-sm text-gray-200">
                {articles.length} {articles.length === 1 ? 'story' : 'stories'}
              </span>
            </span>
          </Link>
        )
      })}
    </div>
  )
}
