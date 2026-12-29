#!/bin/bash
# Regenera el libro en Word a partir de content/*.md (requiere pandoc: https://pandoc.org).
# Uso: desde la raíz del repositorio,  bash tools/construir_libro.sh
set -e
cd "$(dirname "$0")/.."
# Los enlaces internos a las pruebas interactivas se convierten en direcciones completas para el Word.
TMP=$(mktemp -d); trap 'rm -rf "$TMP"' EXIT
cp content/*.md "$TMP"/ && sed -i -E 's/^### (.*) \{\.(normal|consulta|urgente)\}$/### \1 [\2]/' "$TMP"/*.md && sed -i 's#](/\(pruebas\|laboratorio\|consulta\|preguntas\|calculadora\|datos\)#](https://cerebro.smasp.org/\1#g' "$TMP"/*.md
pandoc "$TMP"/*.md -f markdown+fenced_divs+pipe_tables \
  -o descargas/Cerebro_Guia_de_Referencia_2026.docx \
  --reference-doc=tools/ref.docx --toc --toc-depth=2 --number-sections --resource-path=.
echo "Hecho: descargas/Cerebro_Guia_de_Referencia_2026.docx"
