
import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Router, RouterLink } from '@angular/router';
import { Auth } from '../../services/auth';

@Component({
  selector: 'app-customer-register',
  standalone: true,
  imports: [CommonModule, FormsModule,RouterLink],
  templateUrl: './customer-register.html',
  styleUrl: './customer-register.scss'
})
export class CustomerRegister {

  name = '';
  email = '';
  phone = '';
  password = '';
  password_confirmation = '';

  showPassword = false;
  loading = false;
  errorMessage = '';

  constructor(
    private authService: Auth,
    private router: Router
  ) {}

  register(): void {
    this.errorMessage = '';

    if (
      !this.name ||
      !this.email ||
      !this.phone ||
      !this.password ||
      !this.password_confirmation
    ) {
      this.errorMessage = 'Please fill in all fields.';
      return;
    }

    if (this.password !== this.password_confirmation) {
      this.errorMessage = 'Passwords do not match.';
      return;
    }

    if (this.password.length < 8) {
      this.errorMessage = 'Password must contain at least 8 characters.';
      return;
    }

    this.loading = true;

    this.authService.register({
      name: this.name,
      email: this.email,
      phone: this.phone,
      password: this.password,
      password_confirmation: this.password_confirmation
    }).subscribe({
      next: () => {
        this.loading = false;
        this.router.navigate(['/']);
      },
      error: (error) => {
        this.loading = false;

        if (error.error?.errors) {
          const errors = error.error.errors;
          this.errorMessage = Object.values(errors).flat().join(' ');
        } else {
          this.errorMessage =
            error.error?.message || 'Registration failed. Please try again.';
        }
      }
    });
  }
}
