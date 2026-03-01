-- CreateTable
CREATE TABLE "CCe" (
    "id" TEXT NOT NULL,
    "nfeId" TEXT NOT NULL,
    "sequencia" INTEGER NOT NULL,
    "correcao" TEXT NOT NULL,
    "protocolo" TEXT,
    "xml" TEXT,
    "status" TEXT NOT NULL DEFAULT 'PENDENTE',
    "motivoRejeicao" TEXT,
    "createdAt" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,
    "updatedAt" TIMESTAMP(3) NOT NULL,

    CONSTRAINT "CCe_pkey" PRIMARY KEY ("id")
);

-- CreateIndex
CREATE INDEX "CCe_nfeId_idx" ON "CCe"("nfeId");

-- CreateIndex
CREATE UNIQUE INDEX "CCe_nfeId_sequencia_key" ON "CCe"("nfeId", "sequencia");

-- AddForeignKey
ALTER TABLE "CCe" ADD CONSTRAINT "CCe_nfeId_fkey" FOREIGN KEY ("nfeId") REFERENCES "NFe"("id") ON DELETE RESTRICT ON UPDATE CASCADE;
