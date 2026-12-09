import { Component, OnInit } from '@angular/core';
import { RouterLink } from '@angular/router';
import { Product } from '../../services/product';

@Component({
  selector: 'app-home',
  standalone: true,
  imports: [RouterLink],
  templateUrl: './home.html',
  styleUrl: './home.scss'
})
export class Home implements OnInit {

  products: any[] = [];
  categories: any[] = [];

  loading = true;
  errorMessage = '';

  constructor(private productService: Product) {}

  ngOnInit(): void {
    this.loadProducts();
    this.loadCategories();
  }

  loadProducts(): void {
    this.productService.getProducts().subscribe({
      next: (response) => {
        this.products = response.data.data
          .filter((item: any) => item.images && item.images.length > 0)
          .slice(0, 4);

        this.loading = false;
      },
      error: (error) => {
        console.error('Product loading error:', error);
        this.errorMessage = 'Unable to load products.';
        this.loading = false;
      }
    });
  }

  loadCategories(): void {
  this.productService.getCategories().subscribe({
    next: (response) => {
      const order = ['shoes', 'chappals', 'sunglasses', 'bracelets'];

      this.categories = response.data.sort(
        (a: any, b: any) =>
          order.indexOf(a.slug) - order.indexOf(b.slug)
      );
    },
    error: (error) => {
      console.error('Category loading error:', error);
    }
  });
}

  
}
