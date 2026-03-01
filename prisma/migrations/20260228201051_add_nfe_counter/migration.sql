-- CreateTable
CREATE TABLE "NFeCounter" (
    "id" TEXT NOT NULL,
    "serie" INTEGER NOT NULL,
    "ultimoNumero" INTEGER NOT NULL DEFAULT 0,
    "createdAt" TIMESTAMP(3) NOT NULL DEFAULT CURRENT_TIMESTAMP,
    "updatedAt" TIMESTAMP(3) NOT NULL,

    CONSTRAINT "NFeCounter_pkey" PRIMARY KEY ("id")
);

-- CreateIndex
CREATE UNIQUE INDEX "NFeCounter_serie_key" ON "NFeCounter"("serie");

-- CreateIndex
CREATE INDEX "NFeCounter_serie_idx" ON "NFeCounter"("serie");
