import { BrowserRouter, Route, Routes } from 'react-router-dom';
import Layout from './components/Layout';
import AboutPage from './pages/AboutPage';
import ArticleDetailPage from './pages/ArticleDetailPage';
import ArticlesPage from './pages/ArticlesPage';
import ContactPage from './pages/ContactPage';
import HomePage from './pages/HomePage';
import NotFoundPage from './pages/NotFoundPage';
import ProductDetailPage from './pages/ProductDetailPage';
import ProductsPage from './pages/ProductsPage';
import ServicesPage from './pages/ServicesPage';

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route
          path="/"
          element={
            <Layout>
              <HomePage />
            </Layout>
          }
        />
        <Route
          path="/tentang-kami"
          element={
            <Layout>
              <AboutPage />
            </Layout>
          }
        />
        <Route
          path="/produk"
          element={
            <Layout>
              <ProductsPage />
            </Layout>
          }
        />
        <Route
          path="/produk/:slug"
          element={
            <Layout>
              <ProductDetailPage />
            </Layout>
          }
        />
        <Route
          path="/layanan"
          element={
            <Layout>
              <ServicesPage />
            </Layout>
          }
        />
        <Route
          path="/artikel"
          element={
            <Layout>
              <ArticlesPage />
            </Layout>
          }
        />
        <Route
          path="/artikel/:slug"
          element={
            <Layout>
              <ArticleDetailPage />
            </Layout>
          }
        />
        <Route
          path="/kontak"
          element={
            <Layout>
              <ContactPage />
            </Layout>
          }
        />
        <Route
          path="*"
          element={
            <Layout solidHeader>
              <NotFoundPage />
            </Layout>
          }
        />
      </Routes>
    </BrowserRouter>
  );
}
