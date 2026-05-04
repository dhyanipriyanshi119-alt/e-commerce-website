import { useState, useEffect } from 'react'
import { Container, Row, Col, Card, Button, Badge, Spinner } from 'react-bootstrap'
import axios from 'axios'
import ProductCard from '../components/ProductCard'
import toast from 'react-hot-toast'

const categories = [
  { id: 'all', name: 'All Products', icon: '🛍️' },
  { id: 'Summer', name: 'Summer', icon: '☀️' },
  { id: 'Winter', name: 'Winter', icon: '❄️' },
  { id: 'Cosmetics', name: 'Cosmetics', icon: '💄' },
  { id: 'Footwear', name: 'Footwear', icon: '👠' }
];

const Home = () => {
  const [products, setProducts] = useState([])
  const [loading, setLoading] = useState(true)
  const [selectedCategory, setSelectedCategory] = useState('all')
  const [error, setError] = useState(null)

  const fetchProducts = async (category = 'all') => {
    setLoading(true)
    setError(null)
    try {
      const { data } = await axios.get(`/pages/api/products.php?category=${category}`)
      if (data.success) {
        setProducts(data.data)
      }
    } catch (err) {
      setError('Failed to load products')
      toast.error('Failed to load products')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    fetchProducts(selectedCategory)
  }, [selectedCategory])

  return (
    <>
      <div className="text-center mb-5">
        <h1 className="display-4 fw-bold mb-3">Welcome to Custom Shop</h1>
        <p className="lead text-muted">Discover amazing products with modern design</p>
      </div>

      {/* Category Filter */}
      <Row className="mb-5">
        {categories.map((cat) => (
          <Col md={2} sm={3} xs={6} key={cat.id} className="mb-3">
            <Button
              variant={selectedCategory === cat.id ? 'primary' : 'outline-primary'}
              className="w-100 p-3 rounded-3 text-start"
              onClick={() => setSelectedCategory(cat.id)}
            >
              <div className="d-flex align-items-center">
                <span className="fs-4 me-2">{cat.icon}</span>
                <div>
                  <div className="fw-semibold">{cat.name}</div>
                  {selectedCategory === cat.id && (
                    <small className="text-white-50">Active</small>
                  )}
                </div>
              </div>
            </Button>
          </Col>
        ))}
      </Row>

      {/* Products Grid */}
      <div className="mb-5">
        <div className="d-flex justify-content-between align-items-center mb-4">
          <h2 className="h3 mb-0">
            {selectedCategory === 'all' ? 'All Products' : selectedCategory} 
            ({products.length})
          </h2>
          <Button variant="outline-success">Filters</Button>
        </div>

        {loading ? (
          <div className="text-center py-5">
            <Spinner animation="border" className="mb-3" />
            <div>Loading products...</div>
          </div>
        ) : error ? (
          <div className="text-center py-5">
            <h4 className="text-danger mb-3">{error}</h4>
            <Button onClick={() => fetchProducts(selectedCategory)}>Retry</Button>
          </div>
        ) : (
          <Row xs={2} md={3} lg={4} xl={5} className="g-4">
            {products.map((product) => (
              <Col key={product.id}>
                <ProductCard product={product} />
              </Col>
            ))}
          </Row>
        )}
      </div>
    </>
  )
}

export default Home

