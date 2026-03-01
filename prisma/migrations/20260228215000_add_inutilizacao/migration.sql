-- CreateTable
CREATE TABLE "NFeInutilizacao" (
    "id" TEXT NOT NULL,
    "serie" INTEGER NOT NULL,
    "numeroInicial" INTEGER NOT NULL,
    "numeroFinal" INTEGER NOT NULL,
    "ano" INTEGER NOT NULL,
    "justificativa" TEXT NOT NULL,
    "protocolo" TEXT,
    "xml" TEXT,
    "status" TEXT NOT NULL DEFAULT 'PENDENTE',
    "motivoRejeicao" TEXT,
    "createdAt" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,
    "updatedAt" TIMESTAMP(3) NOT NULL,

    CONSTRAINT "NFeInutilizacao_pkey" PRIMARY KEY ("id")
);

-- CreateIndex
CREATE INDEX "NFeInutilizacao_serie_numeroInicial_numeroFinal_idx" ON "NFeInutilizacao"("serie", "numeroInicial", "numeroFinal");
