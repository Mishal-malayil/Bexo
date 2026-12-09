import { Component, OnInit } from '@angular/core';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { Product } from '../../services/product';
import { Cart } from '../../services/cart';

@Component({
  selector: 'app-product-details',
  standalone: true,
  imports: [RouterLink],
  templateUrl: './product-details.html',
  styleUrl: './product-details.scss',
})
export class ProductDetails implements OnInit {

  product: any = null;
  loading = true;
  errorMessage = '';

  selectedImage = '';
  selectedVariant: any = null;
  quantity = 1;  
  
  cartMessage = '';
cartError = '';
addingToCart = false;

  constructor(
    private route: ActivatedRoute,
    private productService: Product,
    private cartService: Cart
  ) {}


  ngOnInit(): void {
    const slug = this.route.snapshot.paramMap.get('slug');

    if (slug) {
      this.loadProduct(slug);
    } else {
      this.errorMessage = 'Product not found.';
      this.loading = false;
    }
  }

  loadProduct(slug: string): void {
    this.productService.getProductBySlug(slug).subscribe({
      next: (response) => {
  this.product = response.data;

  console.log('Product ID:', this.product.id);
  console.log('Product Slug:', this.product.slug);
  console.log('Product Name:', this.product.name);
  console.log('Variants:', this.product.variants);

  this.selectedImage =
    this.product.images?.[0]?.image_url || '';

  this.loading = false;
},
      error: (error) => {
        console.error('Product details error:', error);
        this.errorMessage = 'Unable to load product details.';
        this.loading = false;
      }
    });
  }

  // Image Gallery
  selectImage(imageUrl: string): void {
    this.selectedImage = imageUrl;
  }

  // Size Selection
  selectVariant(variant: any): void {
    this.selectedVariant = variant;
    this.quantity = 1;
  }

  // Quantity Increase
  increaseQuantity(): void {
    if (this.quantity < this.availableStock) {
      this.quantity++;
    }
  }

  // Quantity Decrease
  decreaseQuantity(): void {
    if (this.quantity > 1) {
      this.quantity--;
    }
  }

  // Available Stock
  get availableStock(): number {
    return Number(
      this.selectedVariant
        ? this.selectedVariant.stock
        : this.product?.stock || 0
    );
  }

  addToCart(): void {
  this.cartMessage = '';
  this.cartError = '';

  if (!this.product) return;

  if (this.product.variants?.length > 0 && !this.selectedVariant) {
    this.cartError = 'Please select a size first.';
    return;
  }

  if (this.availableStock <= 0) {
    this.cartError = 'This product is out of stock.';
    return;
  }

  this.addingToCart = true;

  this.cartService.addToCart(
    this.product.id,
    this.selectedVariant?.id ?? null,
    this.quantity
  ).subscribe({
    next: (response) => {
      this.cartMessage = response.message;
      this.addingToCart = false;
    },
    error: (error) => {
      this.cartError =
        error.error?.message || 'Unable to add product to cart.';
      this.addingToCart = false;
    }
  });
}
}
