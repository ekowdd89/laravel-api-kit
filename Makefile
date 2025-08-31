.PHONY: start pdev upprod keys
start:
	@php artisan serve
updev:
	docker-compose up --build -d --remove-orphans
upprod:
	docker-compose -f docker-compose.yml up --build
keys:
	@bash setup-key
