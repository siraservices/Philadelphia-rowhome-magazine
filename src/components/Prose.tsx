// Body text for the written pages, matching the story layout.
export default function Prose({ children }: { children: React.ReactNode }) {
  return (
    <section className="py-12 md:py-16">
      <div className="container-magazine">
        <div className="prose prose-lg mx-auto max-w-3xl prose-a:text-red-700 hover:prose-a:text-primary-red">
          {children}
        </div>
      </div>
    </section>
  )
}
