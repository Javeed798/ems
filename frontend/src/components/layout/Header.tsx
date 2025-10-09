'use client'

import Link from 'next/link'
import { usePathname } from 'next/navigation'
import { Calendar, Users, Clock } from 'lucide-react'
import { Button } from '../ui/button'
import { Badge } from '../ui/badge'

export function Header() {
  const pathname = usePathname()
  
  return (
    <header className="bg-white shadow-sm border-b sticky top-0 z-50">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center py-4">
          <Link href="/" className="flex items-center space-x-3 hover:opacity-80 transition">
            <Calendar className="h-8 w-8 text-blue-600" />
            <h1 className="text-xl font-bold text-gray-900">Event Management</h1>
          </Link>
          
          <nav className="flex items-center space-x-4">
            <Link href="/">
              <Button variant={pathname === '/' ? 'default' : 'ghost'}>
                Home
              </Button>
            </Link>
            <Link href="/events">
              <Button variant={pathname === '/events' ? 'default' : 'ghost'}>
                Events
              </Button>
            </Link>
            <Link href="/events/timezone-filter">
              <Button variant={pathname === '/events/timezone-filter' ? 'default' : 'ghost'}>
                <Clock className="mr-2 h-4 w-4" />
                Timezone Filter
              </Button>
            </Link>
            <Link href="/attendees">
              <Button variant={pathname === '/attendees' ? 'default' : 'ghost'}>
                <Users className="mr-2 h-4 w-4" />
                Add Attendees
              </Button>
            </Link>
            <Badge variant="secondary" className="bg-green-100 text-green-800">
              <div className="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
              Online
            </Badge>
          </nav>
        </div>
      </div>
    </header>
  )
}
