"use strict";
var __createBinding = (this && this.__createBinding) || (Object.create ? (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    var desc = Object.getOwnPropertyDescriptor(m, k);
    if (!desc || ("get" in desc ? !m.__esModule : desc.writable || desc.configurable)) {
      desc = { enumerable: true, get: function() { return m[k]; } };
    }
    Object.defineProperty(o, k2, desc);
}) : (function(o, m, k, k2) {
    if (k2 === undefined) k2 = k;
    o[k2] = m[k];
}));
var __setModuleDefault = (this && this.__setModuleDefault) || (Object.create ? (function(o, v) {
    Object.defineProperty(o, "default", { enumerable: true, value: v });
}) : function(o, v) {
    o["default"] = v;
});
var __importStar = (this && this.__importStar) || (function () {
    var ownKeys = function(o) {
        ownKeys = Object.getOwnPropertyNames || function (o) {
            var ar = [];
            for (var k in o) if (Object.prototype.hasOwnProperty.call(o, k)) ar[ar.length] = k;
            return ar;
        };
        return ownKeys(o);
    };
    return function (mod) {
        if (mod && mod.__esModule) return mod;
        var result = {};
        if (mod != null) for (var k = ownKeys(mod), i = 0; i < k.length; i++) if (k[i] !== "default") __createBinding(result, mod, k[i]);
        __setModuleDefault(result, mod);
        return result;
    };
})();
Object.defineProperty(exports, "__esModule", { value: true });
exports.saveXml = saveXml;
exports.saveDanfe = saveDanfe;
exports.getStoredXml = getStoredXml;
const fs = __importStar(require("fs"));
const path = __importStar(require("path"));
const env_1 = require("./env");
function ensureDir(dir) {
    if (!fs.existsSync(dir)) {
        fs.mkdirSync(dir, { recursive: true });
    }
}
function buildPath(cnpj, ref) {
    const now = new Date();
    const yyyy = now.getFullYear().toString();
    const mm = (now.getMonth() + 1).toString().padStart(2, '0');
    return path.join(env_1.FISCAL_ENV.storageRoot, cnpj, yyyy, mm, ref);
}
function saveXml(cnpj, ref, xml) {
    const dir = buildPath(cnpj, ref);
    ensureDir(dir);
    const filePath = path.join(dir, 'nfe.xml');
    fs.writeFileSync(filePath, xml, 'utf-8');
    return filePath;
}
function saveDanfe(cnpj, ref, pdfBuffer) {
    const dir = buildPath(cnpj, ref);
    ensureDir(dir);
    const filePath = path.join(dir, 'danfe.pdf');
    fs.writeFileSync(filePath, pdfBuffer);
    return filePath;
}
function getStoredXml(cnpj, ref) {
    const filePath = path.join(buildPath(cnpj, ref), 'nfe.xml');
    return fs.existsSync(filePath) ? fs.readFileSync(filePath, 'utf-8') : null;
}
