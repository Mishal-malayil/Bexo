import { Component, OnInit } from '@angular/core';
import { RouterLink } from '@angular/router';
import { Cart as CartService } from '../../services/cart';

@Component({
  selector: 'app-cart',
  standalone: true,
  imports: [RouterLink],
  templateUrl: './cart.html',
  styleUrl: './cart.scss'
})
export class Cart implements OnInit {

  cartItems: any[] = [];
  total = 0;
  loading = true;
  errorMessage = '';

  constructor(private cartService: CartService) {}

  ngOnInit(): void {
    this.loadCart();
  }

  loadCart(): void {
    this.loading = true;

    this.cartService.getCart().subscribe({
      next: (response) => {
        this.cartItems = response.data.items;
        this.total = Number(response.total);
        this.loading = false;
      },
      error: (error) => {
        console.error('Cart loading error:', error);
        this.errorMessage = 'Unable to load your cart.';
        this.loading = false;
      }
    });
  }

  updateQuantity(item: any, quantity: number): void {
    if (quantity < 1) return;

    this.cartService.updateCartItem(item.id, quantity).subscribe({
      next: () => this.loadCart(),
      error: (error) => {
        alert(error.error?.message || 'Unable to update quantity.');
      }
    });
  }

  removeItem(itemId: number): void {
    if (!confirm('Are you sure you want to remove this product?')) return;

    this.cartService.removeCartItem(itemId).subscribe({
      next: () => this.loadCart(),
      error: () => {
        this.errorMessage = 'Unable to remove product.';
      }
    });
  }

  getItemPrice(item: any): number {
    return Number(item.product.price) * item.quantity;
  }
}