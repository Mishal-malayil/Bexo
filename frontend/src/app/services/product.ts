import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root',
})
export class Product {

  private apiUrl = 'http://127.0.0.1:8000/api';

  constructor(private http: HttpClient) {}

getProducts(
  category?: string,
  minPrice?: number | null,
  maxPrice?: number | null,
  search?: string
): Observable<any> {

  let params: any = {};

  if (category) params.category = category;

  if (minPrice !== null && minPrice !== undefined) {
    params.min_price = minPrice;
  }

  if (maxPrice !== null && maxPrice !== undefined) {
    params.max_price = maxPrice;
  }

  if (search) params.search = search;

  return this.http.get<any>(`${this.apiUrl}/products`, { params });
}

  getCategories(): Observable<any> {
    return this.http.get<any>(`${this.apiUrl}/categories`);
  }
  
  getProductBySlug(slug: string): Observable<any> {
  return this.http.get<any>(`${this.apiUrl}/products/${slug}`);
}
}
