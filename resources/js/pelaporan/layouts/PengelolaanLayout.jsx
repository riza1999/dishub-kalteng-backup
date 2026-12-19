import { Link, usePage } from '@inertiajs/react'
import { BookOpen, Building2, Cctv, CalendarClock, ClipboardCheck, ClipboardList, Home, MapPin, MapPinned, Route, ShieldCheck, Tent, Waypoints } from 'lucide-react'
import NavUser from '@/components/NavUser'
import { Separator } from '@/components/ui/separator'
import {
  Sidebar, SidebarContent, SidebarFooter, SidebarGroup, SidebarGroupLabel, SidebarHeader, SidebarInset,
  SidebarMenu, SidebarMenuButton, SidebarMenuItem, SidebarProvider, SidebarTrigger, useSidebar,
} from '@/components/ui/sidebar'

function NavItem({ item, url }) {
  const { isMobile, setOpenMobile } = useSidebar()
  const aktif = url === item.href || url.startsWith(`${item.href}/`)
  return (
    <SidebarMenuItem>
      <SidebarMenuButton asChild isActive={aktif}>
        <Link href={item.href} onClick={() => isMobile && setOpenMobile(false)}>
          <item.icon />
          <span>{item.label}</span>
        </Link>
      </SidebarMenuButton>
    </SidebarMenuItem>
  )
}

function Menu({ label, items, url }) {
  if (items.length === 0) return null
  return (
    <SidebarGroup>
      <SidebarGroupLabel>{label}</SidebarGroupLabel>
      <SidebarMenu>{items.map((i) => <NavItem key={i.href} item={i} url={url} />)}</SidebarMenu>
    </SidebarGroup>
  )
}

export default function PengelolaanLayout({ title, children }) {
  const { props, url } = usePage()
  const { flash, auth } = props
  const path = url.split('?')[0]
  const success = flash?.success
  const warning = flash?.warning
  const roles = auth?.roles ?? []
  const operator = roles.includes('operator-simpul')
  const operatorPosko = roles.includes('operator-posko')
  const pengelola = roles.includes('admin-pelaporan') || roles.includes('superadmin')

  const utama = [
    operator && { href: '/pelaporan/beranda', label: 'Beranda', icon: Home },
    operatorPosko && { href: '/pelaporan/posko', label: 'Beranda', icon: Home },
    operatorPosko && { href: '/pelaporan/kelola-posko', label: 'Posko', icon: MapPinned },
    pengelola && { href: '/pelaporan/laporan', label: 'Laporan Simpul', icon: ClipboardList },
    pengelola && { href: '/pelaporan/laporan-posko', label: 'Laporan Posko', icon: ClipboardCheck },
    (pengelola || operator) && { href: '/pelaporan/jadwal-rutin', label: 'Jadwal Rutin', icon: CalendarClock },
  ].filter(Boolean)

  const data = [
    pengelola && { href: '/pelaporan/simpul', label: 'Simpul', icon: Waypoints },
    pengelola && { href: '/pelaporan/kelola-posko', label: 'Posko', icon: MapPinned },
    pengelola && { href: '/pelaporan/operator-posko', label: 'Operator Posko', icon: Tent },
    pengelola && { href: '/pelaporan/tempat', label: 'Tempat', icon: MapPin },
    pengelola && { href: '/pelaporan/cctv', label: 'CCTV', icon: Cctv },
    pengelola && { href: '/pelaporan/instansi', label: 'Instansi', icon: Building2 },
    pengelola && { href: '/pelaporan/periode', label: 'Periode', icon: Route },
    roles.includes('superadmin') && { href: '/pelaporan/admin-pelaporan', label: 'Admin Pelaporan', icon: ShieldCheck },
  ].filter(Boolean)

  const bantuan = [
    (operator || operatorPosko || pengelola) && { href: '/pelaporan/panduan', label: 'Panduan', icon: BookOpen },
  ].filter(Boolean)

  return (
    <SidebarProvider>
      <Sidebar>
        <SidebarHeader>
          <div className="flex items-center gap-3 px-2 py-1.5">
            <img src="/assets/images/logo-pelaporan.png" alt="" width={34} height={40} className="h-10 w-auto shrink-0 object-contain" />
            <span className="grid min-w-0 text-sm leading-tight">
              <span className="truncate font-semibold">Pelaporan</span>
              <span className="truncate text-xs text-muted-foreground">Dishub Kalteng</span>
            </span>
          </div>
        </SidebarHeader>
        <SidebarContent>
          <Menu label="Pelaporan" items={utama} url={path} />
          <Menu label="Data Master" items={data} url={path} />
          <Menu label="Bantuan" items={bantuan} url={path} />
        </SidebarContent>
        <SidebarFooter>
          <NavUser name={auth?.name} roles={auth?.roles} />
        </SidebarFooter>
      </Sidebar>

      <SidebarInset>
        <header className="sticky top-0 z-10 flex h-14 shrink-0 items-center gap-2 rounded-t-xl border-b bg-background/90 px-3 backdrop-blur md:h-12 md:px-4">
          <SidebarTrigger className="-ml-1" />
          <Separator orientation="vertical" className="mx-1 data-[orientation=vertical]:h-4" />
          <h1 className="truncate text-base font-medium">{title}</h1>
        </header>
        <div className="flex flex-1 flex-col gap-4 p-3 md:p-6">
          {success && (
            <p role="status" className="rounded-md border bg-secondary px-3 py-2 text-sm">{success}</p>
          )}
          {warning && (
            <p role="alert" className="rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900">{warning}</p>
          )}
          {children}
        </div>
      </SidebarInset>
    </SidebarProvider>
  )
}
