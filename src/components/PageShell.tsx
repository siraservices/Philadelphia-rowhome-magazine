import Link from 'next/link'
import Header from '@/components/Header'
import Footer from '@/components/Footer'

interface PageShellProps {
  title: string
  intro?: string
  parent?: { name: string; href: string }
  children: React.ReactNode
}

// Header, breadcrumbs, title band and footer shared by the information pages.
export default function PageShell({ title, intro, parent, children }: PageShellProps) {
  return (
    <div className="min-h-screen bg-white">
      <Header />

      <main>
        <section className="bg-background-light py-12 md:py-16">
          <div className="container-magazine">
            <nav aria-label="Breadcrumb" className="mb-8 flex flex-wrap items-center gap-2 text-sm text-text-light">
              <Link href="/" className="transition-colors hover:text-text-dark">
                Home
              </Link>
              <span aria-hidden="true">/</span>
              {parent && (
                <>
                  <Link href={parent.href} className="transition-colors hover:text-text-dark">
                    {parent.name}
                  </Link>
                  <span aria-hidden="true">/</span>
                </>
              )}
              <span aria-current="page" className="text-text-dark">{title}</span>
            </nav>
            <div className="mx-auto max-w-3xl text-center">
              <h1 className="font-serif text-4xl font-bold md:text-5xl">{title}</h1>
              {intro && <p className="mt-6 text-xl leading-relaxed text-text-light">{intro}</p>}
            </div>
          </div>
        </section>

        {children}
      </main>

      <Footer />
    </div>
  )
}
