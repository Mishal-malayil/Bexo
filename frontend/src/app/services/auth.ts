
import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable, tap } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class Auth {

  private apiUrl = 'http://127.0.0.1:8000/api';

  constructor(private http: HttpClient) {}

  // Customer Registration
  register(customerData: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/register`, customerData).pipe(
      tap((response: any) => {
        this.saveCustomerSession(response);
      })
    );
  }

  // Customer Login
  login(credentials: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/login`, credentials).pipe(
      tap((response: any) => {
        this.saveCustomerSession(response);
      })
    );
  }

  // Save Customer Token and Details
  private saveCustomerSession(response: any): void {
    localStorage.setItem('customer_token', response.token);
    localStorage.setItem('customer', JSON.stringify(response.user));
  }

  // Get Logged-in Customer
  getCustomer(): Observable<any> {
    return this.http.get(`${this.apiUrl}/customer/me`, {
      headers: this.getHeaders()
    });
  }

  // Customer Logout
  logout(): Observable<any> {
    return this.http.post(`${this.apiUrl}/logout`, {}, {
      headers: this.getHeaders()
    }).pipe(
      tap(() => {
        this.clearCustomerSession();
      })
    );
  }

  // Authentication Headers
  private getHeaders(): HttpHeaders {
    const token = localStorage.getItem('customer_token');

    return new HttpHeaders({
      Authorization: `Bearer ${token}`,
      Accept: 'application/json'
    });
  }

  // Clear Customer Session
  clearCustomerSession(): void {
    localStorage.removeItem('customer_token');
    localStorage.removeItem('customer');
  }

  // Check Customer Login Status
  isLoggedIn(): boolean {
    return !!localStorage.getItem('customer_token');
  }
}
