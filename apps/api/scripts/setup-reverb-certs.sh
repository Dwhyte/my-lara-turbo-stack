#!/bin/bash

# Script to generate Reverb certificates for Laravel Reverb
# Run from the apps/api directory

set -e

# Colors
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

echo -e "${BLUE}🔒 Setting up Reverb certificates...${NC}\n"

# Get script directory (apps/api)
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )/.." && pwd )"
cd "$SCRIPT_DIR"

# Check if mkcert is installed
if ! command -v mkcert &> /dev/null; then
    echo -e "${YELLOW}⚠️  mkcert is not installed.${NC}"
    echo ""
    echo "Install mkcert:"
    echo "  macOS: brew install mkcert"
    echo "  Linux: sudo apt install libnss3-tools && brew install mkcert"
    echo "  Windows: choco install mkcert"
    exit 1
fi

# Install CA if needed
echo -e "${BLUE}📦 Installing local Certificate Authority...${NC}"
mkcert -install 2>&1 | grep -v "already installed" || true
echo -e "${GREEN}✅ Certificate Authority ready${NC}\n"

# Create certs directory
mkdir -p certs

CERT_FILE="certs/reverb-cert.pem"
KEY_FILE="certs/reverb-key.pem"

# Generate certificates
echo -e "${BLUE}📜 Generating Reverb certificates...${NC}"
mkcert -key-file "$KEY_FILE" -cert-file "$CERT_FILE" \
    localhost 127.0.0.1 ::1 api.brainer.test 0.0.0.0

echo -e "\n${GREEN}✅ Reverb certificates generated successfully!${NC}"
echo "   Certificate: $CERT_FILE"
echo "   Key: $KEY_FILE"
echo ""
echo -e "${BLUE}Next steps for HTTPS WebSocket (wss://):${NC}"
echo "  1. In apps/api/.env set: REVERB_SCHEME=https"
echo "  2. In apps/frontend/.env set: VITE_REVERB_SCHEME=https"
echo "  3. Ensure REVERB_APP_KEY matches VITE_REVERB_APP_KEY in both .env files"
echo "  4. Restart: php artisan reverberate"
echo "  5. Restart your frontend dev server"
echo ""
