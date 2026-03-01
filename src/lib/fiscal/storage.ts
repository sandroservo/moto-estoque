import * as fs from 'fs'
import * as path from 'path'
import { FISCAL_ENV } from './env'

function ensureDir(dir: string) {
    if (!fs.existsSync(dir)) {
        fs.mkdirSync(dir, { recursive: true })
    }
}

function buildPath(cnpj: string, ref: string): string {
    const now = new Date()
    const yyyy = now.getFullYear().toString()
    const mm = (now.getMonth() + 1).toString().padStart(2, '0')
    return path.join(FISCAL_ENV.storageRoot, cnpj, yyyy, mm, ref)
}

export function saveXml(cnpj: string, ref: string, xml: string): string {
    const dir = buildPath(cnpj, ref)
    ensureDir(dir)
    const filePath = path.join(dir, 'nfe.xml')
    fs.writeFileSync(filePath, xml, 'utf-8')
    return filePath
}

export function saveDanfe(cnpj: string, ref: string, pdfBuffer: Buffer): string {
    const dir = buildPath(cnpj, ref)
    ensureDir(dir)
    const filePath = path.join(dir, 'danfe.pdf')
    fs.writeFileSync(filePath, pdfBuffer)
    return filePath
}

export function getStoredXml(cnpj: string, ref: string): string | null {
    const filePath = path.join(buildPath(cnpj, ref), 'nfe.xml')
    return fs.existsSync(filePath) ? fs.readFileSync(filePath, 'utf-8') : null
}
