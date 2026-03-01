import { PrismaClient } from '@prisma/client'

const prisma = new PrismaClient()

async function main() {
  // Seed motos
  const motos = await Promise.all([
    prisma.moto.create({ data: { marca: 'Honda', modelo: 'CG 160', ano: 2023, cor: 'Preta', chassi: '9C2JC4110PR000001', preco: 12900, custo: 10500, km: 0, status: 'DISPONIVEL' } }),
    prisma.moto.create({ data: { marca: 'Yamaha', modelo: 'Factor 150', ano: 2022, cor: 'Azul', chassi: '9C6JE0930NM000002', preco: 11500, custo: 9200, km: 5000, status: 'DISPONIVEL' } }),
    prisma.moto.create({ data: { marca: 'Honda', modelo: 'Pop 110i', ano: 2023, cor: 'Vermelha', chassi: '9C2HB0341PM000003', preco: 8900, custo: 7200, km: 0, status: 'DISPONIVEL' } }),
    prisma.moto.create({ data: { marca: 'Suzuki', modelo: 'GSX-S150', ano: 2021, cor: 'Prata', chassi: 'JS1GW72A3M2000004', preco: 10400, custo: 8500, km: 12000, status: 'RESERVADA' } }),
    prisma.moto.create({ data: { marca: 'Yamaha', modelo: 'MT-03', ano: 2023, cor: 'Cinza', chassi: '9C6RH2040PM000005', preco: 29900, custo: 26000, km: 0, status: 'DISPONIVEL' } }),
  ])

  // Seed cliente
  const cliente = await prisma.cliente.create({
    data: { nome: 'Maria Santos', cpf: '123.456.789-00', telefone: '(11) 99999-0000', email: 'maria@email.com' }
  })

  // Seed venda
  await prisma.venda.create({
    data: { motoId: motos[1].id, clienteId: cliente.id, valor: 11500, desconto: 0, formaPgto: 'FINANCIAMENTO', parcelas: 36, status: 'CONCLUIDA' }
  })
  await prisma.moto.update({ where: { id: motos[1].id }, data: { status: 'VENDIDA' } })

  console.log('✅ Seed concluído!')
}

main().catch(console.error).finally(() => prisma.$disconnect())
