# Route Name Mismatch - RESOLVED ✅

## Problem

**Error**: `Route [terms.buy] not defined`  
**Location**: `resources/views/leads/buy.blade.php:79`  
**Also affected**: `resources/views/leads/sell.blade.php`

### Root Cause
The lead forms (buy and sell) were using incorrect route names with dots:
- `route('terms.buy')` ❌
- `route('terms.sell')` ❌

But the actual routes in `routes/web.php` are named with dashes:
- `route('terms-buy')` ✅
- `route('terms-sell')` ✅

### Why This Happened
Laravel convention typically uses dots for nested routes (e.g., `admin.cars.index`), but for simple routes, we used dashes in the route names. The views were inconsistent with the route definitions.

## Solution Applied

Fixed both lead form views to use the correct route names:

### Files Modified

1. **resources/views/leads/buy.blade.php** (Line 79)
   ```blade
   <!-- Before -->
   <a href="{{ route('terms.buy') }}" ...>
   
   <!-- After -->
   <a href="{{ route('terms-buy') }}" ...>
   ```

2. **resources/views/leads/sell.blade.php** (Line 115)
   ```blade
   <!-- Before -->
   <a href="{{ route('terms.sell') }}" ...>
   
   <!-- After -->
   <a href="{{ route('terms-sell') }}" ...>
   ```

## Route Names Reference

For clarity, here are all the public route names:

### Static Pages
- `home` → `/`
- `about` → `/about`
- `contact` → `/contact`
- `map` → `/map`
- `privacy-policy` → `/privacy-policy`
- `terms-buy` → `/terms-buy` ✅
- `terms-sell` → `/terms-sell` ✅

### Cars
- `cars.index` → `/cars`
- `cars.show` → `/cars/{car}`

### Offers
- `offers.index` → `/offers`

### Lead Forms
- `buy.form` → `GET /buy`
- `buy.store` → `POST /buy`
- `sell.form` → `GET /sell`
- `sell.store` → `POST /sell`

### Calculator
- `installment.calculator` → `GET /installment-calculator`
- `installment.calculate` → `POST /installment-calculator`

### Language
- `lang.switch` → `/lang/{locale}`

## Verification

✅ Searched all blade files for similar issues - none found  
✅ View cache cleared  
✅ Both forms now reference correct routes

## Testing

Visit these pages to verify:
1. `http://localhost:8000/buy` - Buy form should load
2. `http://localhost:8000/sell` - Sell form should load
3. Click "terms and conditions" link in both forms - should work

## Status

✅ **RESOLVED** - Route names in lead forms now match actual route definitions.

---

**Date Fixed**: October 7, 2025  
**Error**: Route [terms.buy] not defined  
**Cause**: Route name mismatch (dots vs dashes)  
**Solution**: Updated view files to use correct route names with dashes
