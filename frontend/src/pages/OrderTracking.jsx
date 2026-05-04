import { useState, useEffect } from 'react'
import { Container, Card, ProgressBar, Badge, Row, Col } from 'react-bootstrap'
import { Package, Truck, MapPin, CheckCircle } from 'lucide-react'

const OrderTracking = () => {
  const [progress, setProgress] = useState(0)
  const [status, setStatus] = useState('Order Confirmed')

  const stages = [
    { step: 'Order Confirmed', icon: Package, progress: 25 },
    { step: 'Processing', icon: Package, progress: 50 },
    { step: 'Shipped', icon: Truck, progress: 75 },
    { step: 'Out for Delivery', icon: MapPin, progress: 90 },
    { step: 'Delivered', icon: CheckCircle, progress: 100 }
  ]

  useEffect(() => {
    let current = 0
    const interval = setInterval(() => {
      if (current < 100) {
        current += 5
        setProgress(current)
        
        const stageIndex = Math.floor(current / 25)
        if (stageIndex < stages.length) {
          setStatus(stages[stageIndex].step)
        }
      } else {
        clearInterval(interval)
      }
    }, 300)

    return () => clearInterval(interval)
  }, [])

  return (
    <Container className="py-5">
      <Row className="justify-content-center">
        <Col md={8}>
          <Card className="shadow-lg border-0 mx-auto" style={{maxWidth: '600px'}}>
            <Card.Header className="bg-gradient text-white text-center py-4">
              <h2 className="mb-2">Order Tracking</h2>
              <Badge bg="light" text="dark" className="fs-6">
                Order #ORD-123456
              </Badge>
            </Card.Header>

            <Card.Body className="p-5">
              {/* Progress Bar */}
              <div className="mb-5">
                <div className="d-flex justify-content-between mb-3">
                  <span className="fw-bold fs-5">{status}</span>
                  <span className="fw-bold fs-5">{progress}%</span>
                </div>
                <ProgressBar 
                  animated 
                  now={progress} 
                  className="rounded-pill"
                  variant={progress === 100 ? 'success' : 'primary'}
                  style={{height: '12px'}}
                />
              </div>

              {/* Timeline */}
              <div className="timeline">
                {stages.map((stage, index) => {
                  const Icon = stage.icon
                  const completed = progress >= stage.progress
                  const active = Math.abs(progress - stage.progress) < 10

                  return (
                    <div key={stage.step} className={`timeline-item mb-4 ${completed ? 'completed' : ''}`}>
                      <div className="d-flex align-items-center">
                        <div className={`timeline-icon rounded-circle d-flex align-items-center justify-content-center me-3 ${
                          completed ? 'bg-success text-white' : 
                          active ? 'bg-primary text-white' : 'bg-light'
                        }`} style={{width: '48px', height: '48px'}}>
                          <Icon size={24} />
                        </div>
                        <div>
                          <h6 className={`mb-1 ${completed ? 'text-success' : active ? 'text-primary fw-bold' : ''}`}>
                            {stage.step}
                          </h6>
                          <small className="text-muted">
                            {completed ? 'Completed' : active ? 'In Progress' : 'Pending'}
                          </small>
                        </div>
                      </div>
                    </div>
                  )
                })}
              </div>

              {progress === 100 && (
                <div className="text-center mt-5 p-4 bg-success bg-opacity-10 rounded-3">
                  <CheckCircle size={64} className="text-success mb-3" />
                  <h3 className="text-success mb-2">Delivered Successfully!</h3>
                  <p className="text-success-emphasis">Thank you for shopping with us!</p>
                </div>
              )}
            </Card.Body>
          </Card>
        </Col>
      </Row>
    </Container>
  )
}

export default OrderTracking

