-- CreateTable: Add contingencia fields to FiscalConfig
ALTER TABLE "FiscalConfig" ADD COLUMN "modoContingencia" BOOLEAN NOT NULL DEFAULT false;
ALTER TABLE "FiscalConfig" ADD COLUMN "motivoContingencia" TEXT;
ALTER TABLE "FiscalConfig" ADD COLUMN "dataEntradaContingencia" TIMESTAMP(3);
