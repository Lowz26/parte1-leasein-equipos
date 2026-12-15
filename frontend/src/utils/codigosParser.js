/**
 * Convierte el texto pegado desde Excel (uno o más códigos por línea)
 * en una lista limpia y sin duplicados preservando el orden original.
 */
export function parseCodigosInput(rawText) {
  if (!rawText || typeof rawText !== 'string') {
    return [];
  }

  const seen = new Set();
  const result = [];

  for (const line of rawText.split(/\r?\n/)) {
    const clean = line.trim();
    if (!clean) {
      continue;
    }

    const key = clean.toLowerCase();
    if (seen.has(key)) {
      continue;
    }

    seen.add(key);
    result.push(clean);
  }

  return result;
}

/**
 * Verifica si el código de un equipo coincide por subcadena (case-insensitive)
 * con alguno de los códigos pegados.
 */
export function matchesAnyCodigo(equipoCodigo, pastedCodigos) {
  if (!pastedCodigos || pastedCodigos.length === 0) {
    return true;
  }

  const target = String(equipoCodigo ?? '').toLowerCase();
  return pastedCodigos.some((sub) => target.includes(sub.toLowerCase()));
}
