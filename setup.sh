#!/bin/bash

# my-lara-turbo-stack - Development Environment Setup Script
# This script sets up the monorepo for development on a new machine

set -e  # Exit on error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Helper functions
print_step() {
    echo -e "\n${BLUE}📦 $1${NC}"
}

print_success() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

check_command() {
    if command -v "$1" &> /dev/null; then
        return 0
    else
        return 1
    fi
}

# Get the script directory
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
cd "$SCRIPT_DIR"

echo -e "${GREEN}"
echo "╔═══════════════════════════════════════════════════════════╗"
echo "║         my-lara-turbo-stack - Development Setup Script           ║"
echo "╚═══════════════════════════════════════════════════════════╝"
echo -e "${NC}"

# Step 1: Check prerequisites
print_step "Checking prerequisites..."

MISSING_DEPS=()

if ! check_command "node"; then
    MISSING_DEPS+=("Node.js")
fi

if ! check_command "pnpm"; then
    MISSING_DEPS+=("pnpm")
fi

if ! check_command "php"; then
    MISSING_DEPS+=("PHP")
fi

if ! check_command "composer"; then
    MISSING_DEPS+=("Composer")
fi

if ! check_command "mkcert"; then
    MISSING_DEPS+=("mkcert")
fi

if [ ${#MISSING_DEPS[@]} -ne 0 ]; then
    print_error "Missing required dependencies:"
    for dep in "${MISSING_DEPS[@]}"; do
        echo "  - $dep"
    done
    echo ""
    echo "Install missing dependencies:"
    echo "  - Node.js: https://nodejs.org/"
    echo "  - pnpm: npm install -g pnpm"
    echo "  - PHP: brew install php (macOS) or use Laravel Herd"
    echo "  - Composer: https://getcomposer.org/"
    echo "  - mkcert: brew install mkcert"
    exit 1
fi

print_success "All prerequisites are installed"

# Step 2: Install pnpm dependencies
print_step "Installing pnpm dependencies..."
if pnpm install; then
    print_success "pnpm dependencies installed"
else
    print_error "Failed to install pnpm dependencies"
    exit 1
fi

# Step 3: Setup Laravel .env file (before composer install to avoid broadcasting errors)
print_step "Setting up Laravel .env file..."
cd apps/api
if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        print_success ".env file created from .env.example"
        print_warning "Please review and update apps/api/.env with your database credentials and other settings"
    else
        print_error ".env.example not found"
        exit 1
    fi
else
    print_success ".env file already exists"
fi

# Temporarily set BROADCAST_CONNECTION to 'log' to avoid Reverb initialization errors during composer install
if grep -q "BROADCAST_CONNECTION=" .env; then
    if [[ "$OSTYPE" == "darwin"* ]]; then
        sed -i '' 's/BROADCAST_CONNECTION=.*/BROADCAST_CONNECTION=log/' .env
    else
        sed -i 's/BROADCAST_CONNECTION=.*/BROADCAST_CONNECTION=log/' .env
    fi
else
    echo "BROADCAST_CONNECTION=log" >> .env
fi
cd "$SCRIPT_DIR"

# Step 4: Install Composer dependencies
print_step "Installing Composer dependencies..."
cd apps/api
if composer install --no-interaction; then
    print_success "Composer dependencies installed"
else
    print_error "Failed to install Composer dependencies"
    exit 1
fi
cd "$SCRIPT_DIR"

# Step 5: Generate Laravel application key
print_step "Generating Laravel application key..."
cd apps/api
if php artisan key:generate --force; then
    print_success "Laravel application key generated"
else
    print_warning "Could not generate application key (may already exist)"
fi
cd "$SCRIPT_DIR"

# Step 6: Setup Reverb certificates
print_step "Setting up Reverb certificates..."
cd apps/api

# Create certs directory if it doesn't exist
mkdir -p certs

REVERB_CERT="certs/reverb-cert.pem"
REVERB_KEY="certs/reverb-key.pem"

if [ ! -f "$REVERB_CERT" ] || [ ! -f "$REVERB_KEY" ]; then
    print_step "Generating Reverb certificates..."
    
    # Check if mkcert CA is installed
    if ! mkcert -install &> /dev/null; then
        print_warning "mkcert CA may not be installed, attempting to install..."
        mkcert -install || print_warning "Could not install mkcert CA (may already be installed)"
    fi
    
    # Generate certificates for common local domains
    # Using api.brainer.test as the domain
    if mkcert -key-file "$REVERB_KEY" -cert-file "$REVERB_CERT" \
        localhost 127.0.0.1 ::1 api.brainer.test 0.0.0.0; then
        print_success "Reverb certificates generated"
        echo "  Certificate: $REVERB_CERT"
        echo "  Key: $REVERB_KEY"
    else
        print_error "Failed to generate Reverb certificates"
        exit 1
    fi
else
    print_success "Reverb certificates already exist"
fi
cd "$SCRIPT_DIR"

# Step 7: Setup frontend HTTPS certificates
print_step "Setting up frontend HTTPS certificates..."
if pnpm setup:https; then
    print_success "Frontend HTTPS certificates set up"
else
    print_error "Failed to set up frontend HTTPS certificates"
    exit 1
fi

# Step 8: Setup frontend .env file
print_step "Setting up frontend .env file..."
cd apps/frontend
if [ ! -f .env ]; then
    # Check if .env.example exists
    if [ -f .env.example ]; then
        cp .env.example .env
        print_success ".env file created from .env.example"
    else
        # Create a basic .env file
        cat > .env << EOF
VITE_API_URL=https://api.brainer.test/graphql
VITE_API_BASE_URL=https://api.brainer.test
VITE_REVERB_APP_KEY=
VITE_REVERB_HOST=api.brainer.test
VITE_REVERB_PORT=8080
VITE_REVERB_SCHEME=https
EOF
        print_success ".env file created with default values"
        print_warning "Please update apps/frontend/.env with your Reverb credentials"
    fi
else
    print_success ".env file already exists"
fi
cd "$SCRIPT_DIR"

# Step 9: Setup Laravel Herd (optional)
print_step "Setting up Laravel Herd..."
cd apps/api

if check_command "herd"; then
    # Use "api.brainer" as the site name to get "api.brainer.test" domain
    HERD_SITE_NAME="api.brainer"
    HERD_DOMAIN="api.brainer.test"
    
    # Check if site already exists
    if herd list | grep -q "$HERD_SITE_NAME"; then
        print_success "Laravel Herd link already exists for '$HERD_SITE_NAME'"
        print_success "Site should be available at https://$HERD_DOMAIN"
    else
        # Check if old site names exist and need cleanup
        if herd list | grep -q "^api$"; then
            print_warning "Found old Herd site 'api'"
            print_step "Unlinking old site..."
            herd unlink api &> /dev/null || true
        fi
        if herd list | grep -q "api-brainer"; then
            print_warning "Found old Herd site 'api-brainer'"
            print_step "Unlinking old site..."
            herd unlink api-brainer &> /dev/null || true
        fi
        
        # Link new site with the desired domain name
        print_step "Linking to Laravel Herd as '$HERD_SITE_NAME'..."
        if herd link "$HERD_SITE_NAME"; then
            print_success "Linked to Laravel Herd as '$HERD_SITE_NAME'"
            print_success "Site will be available at https://$HERD_DOMAIN"
            
            # Secure the site
            print_step "Securing the site with HTTPS..."
            if herd secure "$HERD_SITE_NAME"; then
                print_success "Site secured with HTTPS"
            else
                print_warning "Could not secure site (may already be secured)"
            fi
        else
            print_warning "Could not link to Laravel Herd (may need manual setup)"
            print_warning "Run manually: cd apps/api && herd link $HERD_SITE_NAME && herd secure $HERD_SITE_NAME"
        fi
    fi
else
    print_warning "Laravel Herd not found - skipping Herd setup"
    print_warning "Install Herd from https://herd.laravel.com/ or use 'php artisan serve'"
fi
cd "$SCRIPT_DIR"

# Step 10: Run database migrations
print_step "Running database migrations..."
cd apps/api

# Check if database is configured
if php artisan migrate:status &> /dev/null; then
    print_step "Running migrations..."
    if php artisan migrate --force; then
        print_success "Database migrations completed"
    else
        print_warning "Migrations failed - please check your database configuration in .env"
    fi
else
    print_warning "Could not connect to database - skipping migrations"
    print_warning "Please configure your database in apps/api/.env and run: php artisan migrate"
fi
cd "$SCRIPT_DIR"

# Step 11: Generate Reverb app credentials (if not already set)
print_step "Checking Reverb configuration..."
cd apps/api

# Check if REVERB_APP_KEY is set in .env
if grep -q "REVERB_APP_KEY=$" .env || ! grep -q "REVERB_APP_KEY=" .env; then
    print_step "Generating Reverb app credentials..."
    
    # Generate random values
    REVERB_APP_ID=$(openssl rand -hex 16)
    REVERB_APP_KEY=$(openssl rand -hex 32)
    REVERB_APP_SECRET=$(openssl rand -hex 32)
    
    # Add or update in .env
    if grep -q "REVERB_APP_ID=" .env; then
        if [[ "$OSTYPE" == "darwin"* ]]; then
            sed -i '' "s/REVERB_APP_ID=.*/REVERB_APP_ID=$REVERB_APP_ID/" .env
        else
            sed -i "s/REVERB_APP_ID=.*/REVERB_APP_ID=$REVERB_APP_ID/" .env
        fi
    else
        echo "REVERB_APP_ID=$REVERB_APP_ID" >> .env
    fi
    
    if grep -q "REVERB_APP_KEY=" .env; then
        if [[ "$OSTYPE" == "darwin"* ]]; then
            sed -i '' "s/REVERB_APP_KEY=.*/REVERB_APP_KEY=$REVERB_APP_KEY/" .env
        else
            sed -i "s/REVERB_APP_KEY=.*/REVERB_APP_KEY=$REVERB_APP_KEY/" .env
        fi
    else
        echo "REVERB_APP_KEY=$REVERB_APP_KEY" >> .env
    fi
    
    if grep -q "REVERB_APP_SECRET=" .env; then
        if [[ "$OSTYPE" == "darwin"* ]]; then
            sed -i '' "s/REVERB_APP_SECRET=.*/REVERB_APP_SECRET=$REVERB_APP_SECRET/" .env
        else
            sed -i "s/REVERB_APP_SECRET=.*/REVERB_APP_SECRET=$REVERB_APP_SECRET/" .env
        fi
    else
        echo "REVERB_APP_SECRET=$REVERB_APP_SECRET" >> .env
    fi
    
    # Set REVERB_HOST if not set
    if ! grep -q "REVERB_HOST=" .env; then
        echo "REVERB_HOST=api.brainer.test" >> .env
    fi
    
    # Set REVERB_PORT if not set
    if ! grep -q "REVERB_PORT=" .env; then
        echo "REVERB_PORT=8080" >> .env
    fi
    
    # Set REVERB_SCHEME if not set
    if ! grep -q "REVERB_SCHEME=" .env; then
        echo "REVERB_SCHEME=https" >> .env
    fi
    
    # Set BROADCAST_CONNECTION back to reverb now that credentials are generated
    if grep -q "BROADCAST_CONNECTION=" .env; then
        if [[ "$OSTYPE" == "darwin"* ]]; then
            sed -i '' 's/BROADCAST_CONNECTION=.*/BROADCAST_CONNECTION=reverb/' .env
        else
            sed -i 's/BROADCAST_CONNECTION=.*/BROADCAST_CONNECTION=reverb/' .env
        fi
    else
        echo "BROADCAST_CONNECTION=reverb" >> .env
    fi
    
    print_success "Reverb credentials generated and added to .env"
    
    # Update frontend .env with the same key
    cd "$SCRIPT_DIR/apps/frontend"
    if grep -q "VITE_REVERB_APP_KEY=" .env; then
        if [[ "$OSTYPE" == "darwin"* ]]; then
            sed -i '' "s|VITE_REVERB_APP_KEY=.*|VITE_REVERB_APP_KEY=$REVERB_APP_KEY|" .env
        else
            sed -i "s|VITE_REVERB_APP_KEY=.*|VITE_REVERB_APP_KEY=$REVERB_APP_KEY|" .env
        fi
    else
        echo "VITE_REVERB_APP_KEY=$REVERB_APP_KEY" >> .env
    fi
    print_success "Reverb app key added to frontend .env"
else
    print_success "Reverb credentials already configured"
fi
cd "$SCRIPT_DIR"

# Final summary
echo ""
echo -e "${GREEN}╔═══════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║              Setup Complete! 🎉                          ║${NC}"
echo -e "${GREEN}╚═══════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}Next steps:${NC}"
echo ""
echo "1. Review and update environment files:"
echo "   - apps/api/.env (database, mail, etc.)"
echo "   - apps/frontend/.env (API URLs, Reverb config)"
echo ""
echo "2. Start the development servers:"
echo "   ${GREEN}pnpm dev${NC}"
echo ""
echo "3. In a separate terminal, start the Reverb server:"
echo "   ${GREEN}cd apps/api && php artisan reverb:start${NC}"
echo ""
echo "4. In another terminal, start the queue worker:"
echo "   ${GREEN}cd apps/api && php artisan queue:work${NC}"
echo ""
echo -e "${BLUE}Access points:${NC}"
echo "   - Frontend: https://localhost:5173"
echo "   - API: https://api.brainer.test (if using Herd)"
echo "   - GraphQL: https://api.brainer.test/graphql"
echo ""
echo -e "${YELLOW}Note:${NC} Make sure PostgreSQL and Redis are running!"
echo ""
