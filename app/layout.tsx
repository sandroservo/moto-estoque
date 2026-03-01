import type { Metadata } from "next"
import { Inter } from "next/font/google"
import "./globals.css"
import { Sidebar } from "@/components/Sidebar"

const inter = Inter({ subsets: ["latin"], weight: ["400", "500", "600", "700", "800"] })

export const metadata: Metadata = {
  title: "MotoGest - Gestão Inteligente",
  description: "Sistema moderno de controle de estoque e vendas de motos",
}

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="pt-BR">
      <body className={`${inter.className} bg-zinc-950 text-white antialiased`}>
        <div className="flex min-h-screen relative">
          <Sidebar />
          <main className="flex-1 overflow-auto relative z-10">{children}</main>
        </div>
      </body>
    </html>
  )
}
