-- AlterTable
ALTER TABLE "Cliente" ADD COLUMN     "dataNascimento" TIMESTAMP(3),
ADD COLUMN     "estadoCivil" TEXT,
ADD COLUMN     "genero" TEXT,
ADD COLUMN     "inscricaoEstadual" TEXT,
ADD COLUMN     "orgaoEmissor" TEXT,
ADD COLUMN     "profissao" TEXT,
ADD COLUMN     "rg" TEXT,
ADD COLUMN     "tipoPessoa" TEXT NOT NULL DEFAULT 'FISICA';

-- AlterTable
ALTER TABLE "Moto" ADD COLUMN     "alienada" BOOLEAN NOT NULL DEFAULT false,
ADD COLUMN     "categoria" TEXT,
ADD COLUMN     "cilindradas" INTEGER,
ADD COLUMN     "combustivel" TEXT,
ADD COLUMN     "dataAquisicao" TIMESTAMP(3),
ADD COLUMN     "observacoes" TEXT,
ADD COLUMN     "placa" TEXT,
ADD COLUMN     "renavam" TEXT;

-- AlterTable
ALTER TABLE "OutboxJob" ADD COLUMN     "payload" TEXT;
