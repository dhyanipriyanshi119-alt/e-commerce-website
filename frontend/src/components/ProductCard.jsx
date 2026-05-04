import { Card, Button, Badge, Placeholder } from 'react-bootstrap'
import { Heart } from 'lucide-react'
import { useCartStore } from '../store/cartStore'
import { useState } from 'react'
import toast from 'react-hot-toast'

const ProductCard = ({ product, loading = false }) => {
  const { addToCart, addToWishlist, loading: storeLoading } = useCartStore()
  const [localLoading, setLocalLoading] = useState(false)

  const handleAddToCart = async () => {
    setLocalLoading(true)
    await addToCart(product.id)
    setLocalLoading(false)
  }

  const handleWishlist = async () => {
    await addToWishlist(product.id)
  }

  if (loading) {
    return (
      <Card className="h-100">
        <Placeholder as={Card.Image} animation="glow" />
        <Card.Body>
          <Placeholder as="h5" animation="glow" />
          <Placeholder as="p" animation="glow" />
        </Card.Body>
      </Card>
    )
  }

  return (
    <Card className="h-100 product-hover">
      <Card.Img 
        variant="top" 
        src={`/images/${product.image}`} 
        alt={product.name}
        onError={(e) => {
          e.target.src = '/images/placeholder.jpg'
        }}
        style={{ height: '200px', objectFit: 'cover' }}
      />
      <Card.Body className="d-flex flex-column">
        <Card.Title className="fs-6 fw-semibold">{product.name}</Card.Title>
        <Badge bg="success" className="mb-2">{product.category}</Badge>
        <div className="fw-bold text-success fs-5 mb-3">₹{parseFloat(product.price).toFixed(0)}</div>
        
        {product.stock === 0 && (
          <Badge bg="warning">Out of Stock</Badge>
        )}

        <div className="mt-auto">
          <Button 
            variant="success" 
            className="w-100 mb-2"
            onClick={handleAddToCart}
            disabled={localLoading || storeLoading || product.stock === 0}
          >
            {localLoading ? 'Adding...' : 'Add to Cart'}
          </Button>
          <Button 
            variant="outline-danger" 
            size="sm" 
            className="w-100"
            onClick={handleWishlist}
          >
            <Heart size={16} className="me-1" />
            Wishlist
          </Button>
        </div>
      </Card.Body>
    </Card>
  )
}

export default ProductCard

