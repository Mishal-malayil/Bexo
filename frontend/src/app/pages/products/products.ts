import { Component, OnInit } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { Product } from '../../services/product';

@Component({
  selector: 'app-products',
  standalone: true,
  imports: [RouterLink],
  templateUrl: './products.html',
  styleUrl: './products.scss',
})
export class Products implements OnInit {

  products: any[] = [];
  loading = true;
  errorMessage = '';
  selectedCategory = '';
  minPrice: number | null = null;
maxPrice: number | null = null;
searchTerm = '';
allProducts: any[] = [];

  constructor(
    private productService: Product,
    private route: ActivatedRoute
  ) {}

  ngOnInit(): void {
    this.route.queryParamMap.subscribe(params => {
      this.selectedCategory = params.get('category') || '';
      this.loadProducts();
    });
  }
applyPriceFilter(min: number | null, max: number | null): void {
  this.minPrice = min;
  this.maxPrice = max;
  this.loadProducts();
}
loadProducts(): void {
  this.loading = true;
  this.errorMessage = '';

  this.productService.getProducts(
    this.selectedCategory,
    this.minPrice,
    this.maxPrice,
    this.searchTerm
  ).subscribe({
    next: (response) => {

      this.allProducts = response.data.data;
      this.products = [...this.allProducts];

      this.loading = false;
    },

    error: (error) => {
      console.error('Product loading error:', error);
      this.errorMessage = 'Unable to load products.';
      this.loading = false;
    }
  });
}
sortProducts(sortBy: string): void {
  this.products = [...this.allProducts];

  switch (sortBy) {
    case 'low':
      this.products.sort((a, b) => Number(a.price) - Number(b.price));
      break;

    case 'high':
      this.products.sort((a, b) => Number(b.price) - Number(a.price));
      break;

    case 'newest':
      this.products.sort(
        (a, b) =>
          new Date(b.created_at).getTime() -
          new Date(a.created_at).getTime()
      );
      break;
  }
}
}
