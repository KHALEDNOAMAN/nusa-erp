# NusaERP - Architecture Guide

## Overview
Multi-tenant SaaS ERP platform built with Laravel 13 and Domain-Driven Design (DDD) for SMEs.

## Architecture Layers
```
Presentation (Blade/HTTP) --> Application Services --> Domain Models --> Infrastructure (DB/Queue)
```

## Setup
```bash
git clone https://github.com/Davidst230404/nusa-erp.git
cd nusa-erp
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```