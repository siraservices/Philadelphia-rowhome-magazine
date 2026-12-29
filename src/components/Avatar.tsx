import Image from 'next/image'

interface AvatarProps {
  name: string
  src?: string
  size: number
}

// Shows the person's photo when there is one, otherwise their initials.
export default function Avatar({ name, src, size }: AvatarProps) {
  if (src) {
    return <Image src={src} alt={name} width={size} height={size} className="rounded-full" />
  }

  const initials = name
    .split(/\s+/)
    .map((part) => part[0])
    .slice(0, 2)
    .join('')
    .toUpperCase()

  return (
    <span
      aria-hidden="true"
      className="inline-flex flex-shrink-0 items-center justify-center rounded-full bg-primary-black font-semibold text-white"
      style={{ width: size, height: size, fontSize: size * 0.4 }}
    >
      {initials}
    </span>
  )
}
