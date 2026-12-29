// Facts about the printed magazine. Sources: the Fall 2026 masthead (pages 10-11),
// gohomephilly.com/contact-us and the magazine's Issuu profile, checked December 29, 2026.

export const contact = {
  company: 'Philadelphia RowHome Inc.',
  phone: '215-462-9777',
  phoneHref: 'tel:+12154629777',
  email: 'rowhomejordan@gmail.com',
  poBox: 'P.O. Box 54786',
  city: 'Philadelphia, PA 19148',
}

export function mailto(subject: string): string {
  return `mailto:${contact.email}?subject=${encodeURIComponent(subject)}`
}

// From gohomephilly.com/subscribe and its store page, checked December 29, 2026.
export const subscription = {
  price: 16,
  onlineFee: 5,
  storeUrl: 'https://www.gohomephilly.com/product-page/one-year-four-issue-subscription',
  newsletterUrl: 'https://www.gohomephilly.com/prh-newsletter',
  issues: [
    { season: 'Winter', month: 'January', theme: 'Dining In' },
    { season: 'Spring', month: 'April', theme: 'Real People, Real Stories' },
    { season: 'Summer', month: 'July', theme: 'Hot Spots' },
    { season: 'Fall', month: 'October', theme: 'Salute to Service' },
  ],
}

export const mission =
  'Our mission is to preserve the traditions, showcase the neighborhoods and promote the local businesses that strengthen the economy and improve the quality of life for all of us.'

export interface StaffRole {
  role: string
  names: string[]
}

export const staff: StaffRole[] = [
  { role: 'President, Publisher and Editor', names: ['Dorette Rota Jackson'] },
  { role: 'Vice President, Publisher, Marketing and Promotions', names: ['Dawn Rhoades'] },
  { role: 'Marketing Communications Coordinator', names: ['Carol Vassallo'] },
  { role: 'Marketing and Editorial Assistant', names: ['Larry Gallone'] },
  { role: 'Creative Director and Production', names: ['Omar Rubio'] },
  { role: 'Copy Coordinator', names: ['Jordan Cerone'] },
  { role: 'The Brides Guide', names: ['Joseph Volpe'] },
  { role: 'Photographers', names: ['Andrew Andreozzi', 'Phil Kramer', 'Maria Merlino'] },
  { role: 'Account Manager', names: ['Theresa Palestino'] },
  {
    role: 'Sales Account Managers',
    names: ['Jade Rota Locascio', 'Carlette Ciccone', 'Denise LaRosa', 'John Gallo'],
  },
  { role: 'New Business Development Manager', names: ['Michael Rhoades'] },
]

export const contributors = [
  'Mark Casasanto', 'David Cava', 'Jordan Cerone', 'Frank DePasquale Jr., Esq.',
  'Dorthi DiGilio', 'Victoria DiPietro', 'Joei DiSanto', 'Jamie Flowers', 'Larry Gallone',
  'Brett Jackson', 'Mitzi Jackson', 'Matt Kelchner', 'John Luciano', 'Maria Merlino',
  'John Miller', 'Jim Moylan', 'Joseph Myers', 'John Nacchio', 'Vincent R. Novello, Jr.',
  'Stephen Pagano', 'Anthony Panvini', 'Lou Pinto', 'Ron Rabena', 'Marialena Rago',
  'Michael Rhoades', 'Jane Roser', 'Jade Rota', 'Debbie Russino', 'Charles Sacchetti',
  'Anthony Santini', 'Geno Thackara', 'Dominique Verrecchio', 'Robert “Woody” Woodard',
]

export interface Issue {
  name: string
  published: string
  issuuId: string
  theme?: string
}

const ISSUU_USER = 'philadelphiarowhomemagazine'
export const issuuProfile = `https://issuu.com/${ISSUU_USER}`

// Newest first. Add each new issue at the top and it becomes the current issue.
export const issues: Issue[] = [
  { name: 'Fall 2026', published: '2026-10-11', issuuId: 'prh_fall2026_6ddf2f4b31f8d8', theme: 'Salute to Service and the Blue Sapphire Awards' },
  { name: 'Summer 2026', published: '2026-07-18', issuuId: 'prh_summer2026v3' },
  { name: 'Spring 2026', published: '2026-04-19', issuuId: 'prh_spring2026' },
  { name: 'Winter 2026', published: '2026-01-15', issuuId: 'prh_winter2025', theme: 'Foods from the Family Archives' },
  { name: 'Fall 2025', published: '2025-10-20', issuuId: 'prh_fall2025_54591a74bfb9c1' },
  { name: 'Summer 2025', published: '2025-07-17', issuuId: 'prh_summer2025' },
  { name: 'Spring 2025', published: '2025-04-18', issuuId: 'prh_spring2025' },
  { name: 'Winter 2025', published: '2025-01-11', issuuId: 'winter_2025' },
  { name: 'Fall 2024', published: '2024-10-16', issuuId: 'link_2_', theme: 'Salute to Service and the Blue Sapphire Awards' },
  { name: 'Summer 2024', published: '2024-07-16', issuuId: '1.-prh_summer2024_6' },
  { name: 'Spring 2024', published: '2024-04-21', issuuId: 'prh_spring2024', theme: '20th anniversary issue' },
  { name: 'Winter 2024', published: '2024-01-17', issuuId: 'prh_winter2024_1_' },
  { name: 'Fall 2023', published: '2023-10-16', issuuId: 'prh_fall2023' },
  { name: 'Summer 2023', published: '2023-07-21', issuuId: 'prh_summer2023v2' },
  { name: 'Spring 2023', published: '2023-04-19', issuuId: 'prh_spring2023v2' },
  { name: 'Winter 2023', published: '2023-01-19', issuuId: 'prh_winter2023' },
  { name: 'Fall 2022', published: '2022-10-18', issuuId: 'prh_fall2022' },
  { name: 'Summer 2022', published: '2022-07-13', issuuId: 'prh_summer2022' },
  { name: 'Spring 2022', published: '2022-04-14', issuuId: 'prh_spring2022_1_' },
  { name: 'Winter 2022', published: '2022-01-16', issuuId: 'prh_winter2022_1_' },
  { name: 'Fall 2021', published: '2021-10-18', issuuId: 'prh_fall2021' },
  { name: 'Summer 2021', published: '2021-07-20', issuuId: 'prh_summer2021_rev' },
  { name: 'Spring 2021', published: '2021-04-14', issuuId: 'prh_spring2021__1_' },
  { name: 'Winter 2021', published: '2021-01-14', issuuId: 'prh_winter2021v2' },
  { name: 'Fall 2020', published: '2020-10-14', issuuId: 'prh_fall2020' },
  { name: 'Summer 2020', published: '2020-07-13', issuuId: 'prh_summer2020v3' },
  { name: 'Spring 2020', published: '2020-04-14', issuuId: 'prh_spring2020' },
  { name: 'Winter 2020', published: '2020-01-14', issuuId: 'prh_winter2020__1_' },
]

export const currentIssue = issues[0]

export function issueUrl(issue: Issue): string {
  return `${issuuProfile}/docs/${issue.issuuId}`
}

export function issueEmbedUrl(issue: Issue): string {
  return `https://e.issuu.com/embed.html?d=${issue.issuuId}&u=${ISSUU_USER}`
}
